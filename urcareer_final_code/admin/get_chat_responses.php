<?php
session_start();

// Included Files
include("class/admin.php");
include("class/dbConnection.php");

// Retrieving Session Variable
if (isset($_SESSION["adminId"])) {
    $adminId = $_SESSION["adminId"];
} else {
    $_SESSION['message'] = "Unauthorized access prohibited";
    header('Location: index.php');
    exit(); // Stop execution after redirecting
}

// Retrieving Form Fields
$chat_id = isset($_REQUEST['chat_id']) ? $_REQUEST['chat_id'] : '';

$dbObject = new dbConnection();
$con = $dbObject->getConnection();

$response = []; // Initialize response array

if ($con) {
    $data = [];
    // Construct SQL query condition

    $sql = 'SELECT 
    first_sender.user_id AS first_sender_id,
    first_sender.full_name AS first_sender_name,
    first_sender.phone_number AS first_sender_phone_number,
    first_sender.user_image AS first_sender_image,
    first_receiver.user_id AS first_receiver_id,
    first_receiver.full_name AS first_receiver_name,
    first_receiver.phone_number AS first_receiver_phone_number,
    first_receiver.user_image AS first_receiver_image,
    tb_user.full_name AS username,
    tb_chat_responses.attachment,
    tb_user.phone_number,
    tb_user.user_image,
    tb_chat_responses.sender_id,
    tb_user.user_image AS sender_image,
    u.user_image AS receiver_image,
    tb_chat_responses.receiver_id,
    tb_chat_responses.message AS sender,
    tb_chat_responses.message AS receiver,
    tb_chat_responses.datetime
FROM 
    tb_chat_responses
LEFT JOIN 
    tb_chat ON tb_chat.chat_id = tb_chat_responses.chat_id
LEFT JOIN 
    tb_user ON tb_user.user_id = tb_chat_responses.sender_id
LEFT JOIN 
    tb_user u ON u.user_id = tb_chat_responses.receiver_id
LEFT JOIN 
    tb_user first_sender ON first_sender.user_id = (
        SELECT 
            c1.sender_id
        FROM 
            tb_chat_responses c1
        WHERE 
            c1.chat_id = '.$chat_id.'
            AND c1.datetime = (
                SELECT 
                    MIN(c2.datetime)
                FROM 
                    tb_chat_responses c2
                WHERE 
                    c2.chat_id = c1.chat_id
            )
    )
LEFT JOIN 
    tb_user first_receiver ON first_receiver.user_id = (
        SELECT 
            c3.receiver_id
        FROM 
            tb_chat_responses c3
        WHERE 
            c3.chat_id = '.$chat_id.'
            AND c3.datetime = (
                SELECT 
                    MIN(c4.datetime)
                FROM 
                    tb_chat_responses c4
                WHERE 
                    c4.chat_id = c3.chat_id
            )
    )
WHERE 
    tb_chat_responses.chat_id = '.$chat_id

;

    $result = mysqli_query($con, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        $response['status'] = 200; // Set status as success
        $response['data'] = $data; // Set data field with fetched data
    } else {
        $response['status'] = 500; // Set status as error
        $response['message'] = "Error fetching data from database: " . mysqli_error($con); // Provide error message
    }
} else {
    $response['status'] = 500; // Set status as error
    $response['message'] = "Failed to connect to database."; // Provide error message
}

header('Content-Type: application/json'); // Set response header to JSON
echo json_encode($response);

mysqli_close($con); // Close connection after use
?>
