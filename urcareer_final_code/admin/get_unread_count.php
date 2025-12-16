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


$dbObject = new dbConnection();
$con = $dbObject->getConnection();

$response = []; // Initialize response array

if ($con) {
    $data = [];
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
    (SELECT 
         tb_user.user_id
     FROM 
         tb_chat_responses
     JOIN 
         tb_user ON tb_user.user_id = tb_chat_responses.sender_id
     WHERE 
         tb_chat_responses.chat_id = c.chat_id
     ORDER BY 
         tb_chat_responses.datetime ASC
     LIMIT 1
    ) AS first_sender_id,
    (SELECT 
         tb_user.full_name
     FROM 
         tb_chat_responses
     JOIN 
         tb_user ON tb_user.user_id = tb_chat_responses.sender_id
     WHERE 
         tb_chat_responses.chat_id = c.chat_id
     ORDER BY 
         tb_chat_responses.datetime ASC
     LIMIT 1
    ) AS first_sender_name,
    (SELECT 
         tb_user.phone_number
     FROM 
         tb_chat_responses
     JOIN 
         tb_user ON tb_user.user_id = tb_chat_responses.sender_id
     WHERE 
         tb_chat_responses.chat_id = c.chat_id
     ORDER BY 
         tb_chat_responses.datetime ASC
     LIMIT 1
    ) AS first_sender_phone_number,
    (SELECT 
         IFNULL(CONCAT("https://urcareer.co.in/api/uploads/user_images/", tb_user.user_image),"")
     FROM 
         tb_chat_responses
     JOIN 
         tb_user ON tb_user.user_id = tb_chat_responses.sender_id
     WHERE 
         tb_chat_responses.chat_id = c.chat_id
     ORDER BY 
         tb_chat_responses.datetime ASC
     LIMIT 1
    ) AS first_sender_image,
    (SELECT 
         tb_user.user_id
     FROM 
         tb_chat_responses
     JOIN 
         tb_user ON tb_user.user_id = tb_chat_responses.receiver_id
     WHERE 
         tb_chat_responses.chat_id = c.chat_id
     ORDER BY 
         tb_chat_responses.datetime ASC
     LIMIT 1
    ) AS first_receiver_id,
    (SELECT 
         tb_user.full_name
     FROM 
         tb_chat_responses
     JOIN 
         tb_user ON tb_user.user_id = tb_chat_responses.receiver_id
     WHERE 
         tb_chat_responses.chat_id = c.chat_id
     ORDER BY 
         tb_chat_responses.datetime ASC
     LIMIT 1
    ) AS first_receiver_name,
    (SELECT 
         tb_user.phone_number
     FROM 
         tb_chat_responses
     JOIN 
         tb_user ON tb_user.user_id = tb_chat_responses.receiver_id
     WHERE 
         tb_chat_responses.chat_id = c.chat_id
     ORDER BY 
         tb_chat_responses.datetime ASC
     LIMIT 1
    ) AS first_receiver_phone_number,
    (SELECT 
         IFNULL(CONCAT("https://urcareer.co.in/api/uploads/user_images/", tb_user.user_image),"")
     FROM 
         tb_chat_responses
     JOIN 
         tb_user ON tb_user.user_id = tb_chat_responses.receiver_id
     WHERE 
         tb_chat_responses.chat_id = c.chat_id
     ORDER BY 
         tb_chat_responses.datetime ASC
     LIMIT 1
    ) AS first_receiver_image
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
WHERE 
    c.job_id = ' . $post_id . ' AND c.category_id = ' . $category_id . '
ORDER BY 
    c.datetime DESC

';

    $result = mysqli_query($con, $sql);
    if ($result) {
        if (mysqli_num_rows($result) > 0) { // Check if there is at least one row fetched
            while ($row = mysqli_fetch_assoc($result)) {
                //Check unread messages count
                $unreadSql = 'SELECT COUNT(*) as un_read_count FROM tb_chat_responses 
                              WHERE job_id = '.$row['job_id'].' And category_id='.$row['category_id'].'
                              AND is_read = "0" 
                              AND receiver_id = ' . $row['first_sender_id'];
                $unreadResult = mysqli_query($con, $unreadSql);
                if ($unreadResult) {
                    $unreadRow = mysqli_fetch_assoc($unreadResult);
                    $row['un_read_count'] = $unreadRow['un_read_count'];
                } else {
                    // Error handling if unread count query fails
                    $row['un_read_count'] = 0;
                }
                $data[] = $row;
            }
            $response['status'] = 200; // Set status as success
            $response['data'] = $data; // Set data field with fetched data
        } else {
            $response['status'] = 204; // Set status as no content
            $response['message'] = "No data found"; // Provide message for no content
        }
    } else {
        $response['status'] = 500; // Set status as error
        $response['message'] = "Error fetching data from database: " . mysqli_error($con); // Provide error message
    }
} else {
    $response['status'] = 500; // Set status as error
    $response['message'] = "Error connecting to database"; // Provide error message
}

header('Content-Type: application/json'); // Set response header to JSON
echo json_encode($response);

mysqli_close($con); // Close connection after use
?>
