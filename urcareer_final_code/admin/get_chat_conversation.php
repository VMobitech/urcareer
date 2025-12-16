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
$post_id = isset($_REQUEST['post_id']) ? $_REQUEST['post_id'] : '';
$category_id = isset($_REQUEST['category_id']) ? $_REQUEST['category_id'] : '';
// print_r($post_id);
// print_r($category_id);
$dbObject = new dbConnection();
$con = $dbObject->getConnection();

$response = []; // Initialize response array

if ($con) {
    $data = [];
    mysqli_set_charset($con, "utf8mb4");

    // Construct SQL query condition
    $sql = 'SELECT 
    c.sender_id, 
    c.receiver_id, 
    c.chat_id, 
    c.job_id, 
    c.message, 
    c.is_read, 
    c.datetime, 
    c.status, 
    c.category_id, 
    
    sender.phone_number,
    CASE 
        WHEN c.category_id IN (4, 7) THEN 0
        ELSE c.sub_category_id
    END as sub_category_id,
    sender.full_name as sender_name, 
    receiver.full_name as receiver_name, 
    IFNULL(CONCAT("https://urcareer.co.in/api/uploads/user_images/", sender.user_image),"") as sender_image, 
    IFNULL(CONCAT("https://urcareer.co.in/api/uploads/user_images/", receiver.user_image),"") as receiver_image,
    COALESCE(govt.job_title, private.job_title, institute.institute_name, books.book_title, videos.tutorial_name, current_affairs.title, results.exam_name, questionnaire.title) AS job_title,
    COALESCE(govt.govt_job_id, private.private_job_id, institute.institute_id, books.book_id, videos.video_id, current_affairs.current_affairs_id, results.results_id, questionnaire.questionnaire_id) AS job_id,
    first_sender.user_id AS first_sender_id,first_sender.full_name AS first_sender_name,first_sender.phone_number AS first_sender_number,
IFNULL(first_sender.user_image, "") AS first_sender_image
FROM 
    tb_chat c
JOIN 
    tb_user sender ON sender.user_id = c.sender_id
    
JOIN 
    tb_user receiver ON receiver.user_id = c.receiver_id
LEFT JOIN 
    tb_government_jobs govt ON c.job_id = govt.govt_job_id AND c.category_id = 1
LEFT JOIN 
    tb_private_jobs private ON c.job_id = private.private_job_id AND c.category_id = 2
LEFT JOIN 
    tb_institute institute ON c.job_id = institute.institute_id AND c.category_id = 3
LEFT JOIN 
    tb_books_post books ON c.job_id = books.book_id AND c.category_id = 4
LEFT JOIN 
    tb_videos videos ON c.job_id = videos.video_id AND c.category_id = 5
LEFT JOIN 
    tb_current_affairs current_affairs ON c.job_id = current_affairs.current_affairs_id AND c.category_id = 6
LEFT JOIN 
    tb_results results ON c.job_id = results.results_id AND c.category_id = 7
LEFT JOIN 
    tb_questionnaire questionnaire ON c.job_id = questionnaire.questionnaire_id AND c.category_id = 8
LEFT JOIN 
    tb_user first_sender ON first_sender.user_id = (
        SELECT 
            c1.sender_id
        FROM 
            tb_chat_responses c1
        WHERE 
            c1.chat_id = c.chat_id
            AND c1.datetime = (
                SELECT 
                    MIN(c2.datetime)
                FROM 
                    tb_chat_responses c2
                WHERE 
                    c2.chat_id = c1.chat_id
            )
    )
WHERE 
    c.job_id = ' . $post_id . ' AND
    c.category_id ='.$category_id.'
ORDER BY 
    c.datetime DESC;
'
;




    $result = mysqli_query($con, $sql);
    if ($result) {
        if (mysqli_num_rows($result) > 0) { // Check if there is at least one row fetched
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
            $response['status'] = 200; // Set status as success
            $response['data'] = $data; // Set data field with fetched data
        } else {
            $response['status'] = 204; // Set status as no content
            $response['message'] = "No data found"; // Provide message for no content
        }
    }} else {
        $response['status'] = 500; // Set status as error
        $response['message'] = "Error fetching data from database: " . mysqli_error($con); // Provide error message
    }


header('Content-Type: application/json'); // Set response header to JSON
echo json_encode($response);

mysqli_close($con); // Close connection after use
?>
