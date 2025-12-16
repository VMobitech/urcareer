<?php
session_start();

$con = mysqli_connect('localhost', 'urcareerco_urcareer', 'YeTKyZhI_pTF', 'urcareerco_urcareer')
    or die("connection failed".mysqli_errno());
mysqli_set_charset($con, "utf8mb4");

$subject = $_REQUEST['subject'] ?? 'Notification';
$message = $_REQUEST['message'] ?? '';

// Load Firebase key
$serviceAccountFile = __DIR__ . '/firebase-key.json';
if (!file_exists($serviceAccountFile)) {
    die('Service account file not found');
}
$serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
$projectId = $serviceAccount['project_id'];

// --- Create JWT ---
$header = ['alg' => 'RS256', 'typ' => 'JWT'];
$now = time();
$claim = [
    'iss' => $serviceAccount['client_email'],
    'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
    'aud' => 'https://oauth2.googleapis.com/token',
    'iat' => $now,
    'exp' => $now + 3600
];

$base64UrlHeader = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
$base64UrlClaim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
$jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

// --- Get OAuth2 Access Token ---
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
    'assertion' => $jwt
]));
$response = curl_exec($ch);
curl_close($ch);

$tokenResponse = json_decode($response, true);
$accessToken = $tokenResponse['access_token'] ?? '';
if (!$accessToken) {
    die('Failed to get Firebase access token: ' . $response);
}

// --- Fetch device tokens ---
$query = "SELECT device_token FROM tb_user WHERE device_token IS NOT NULL GROUP BY device_token";
$result = mysqli_query($con, $query);
$deviceTokens = [];
while ($row = mysqli_fetch_assoc($result)) {
    $deviceTokens[] = $row['device_token'];
}

if (empty($deviceTokens)) {
    die('No device tokens found');
}

// --- Send notifications in parallel ---
$multiHandle = curl_multi_init();
$curlHandles = [];
$url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";

foreach ($deviceTokens as $token) {
    $notification = [
        'message' => [
            'token' => $token,
            'notification' => [
                'title' => $subject,
                'body' => $message
            ],
            'data' => [
                'test' => 'yes',
                'sound' => 'default',
                'location' => 'category'
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $accessToken",
            'Content-Type: application/json'
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => json_encode($notification),
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    curl_multi_add_handle($multiHandle, $ch);
    $curlHandles[] = $ch;
}

// Execute all requests simultaneously
$running = null;
do {
    curl_multi_exec($multiHandle, $running);
} while ($running > 0);

// Close all handles
foreach ($curlHandles as $ch) {
    curl_multi_remove_handle($multiHandle, $ch);
    curl_close($ch);
}
curl_multi_close($multiHandle);

$_SESSION['success'] = 'Notification sent successfully';
header('Location: send_notifications.php');
exit;
?>
