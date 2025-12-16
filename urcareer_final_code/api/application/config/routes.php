<?php
defined('BASEPATH') OR exit('No direct script access allowed');


$route['default_controller'] = 'User';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;



$route['send-otp'] = 'User/send_otp';
$route['verify-otp'] ='User/verify_otp';
$route['user-signup'] = 'User/user_signup';
$route['view-profile'] = 'User/view_profile';
$route['category'] = 'User/category';
$route['sub-category'] = 'User/sub_category';
$route['support'] = 'User/support';
$route['states'] = 'User/states';
$route['city-by-state'] = 'User/city_by_state';
$route['qualifications'] = 'User/qualifications';
$route['institute-category'] = 'User/institute_category';
$route['courses-by-institute'] = 'User/courses_by_institute';
$route['government-job-post'] = 'User/government_job_post';
$route['private-job-post'] = 'User/private_job_post'; 
$route['institute-post'] = 'User/institute_post'; 
$route['video-post'] = 'User/video_post'; 
$route['current-affairs-post'] = 'User/current_affairs_post'; 
$route['results-post'] = 'User/results_post';
$route['questionnaire-post'] = 'User/questionnaire_post';
$route['results-post'] = 'User/results_post';
$route['instant-job-post'] = 'User/instant_job_post';
$route['government-job-list'] = 'User/government_job_list';
$route['private-job-list'] = 'User/private_job_list';
$route['institute-job-list'] = 'User/institute_job_list';
$route['video-category'] = 'User/video_category';
$route['video-post-list'] = 'User/video_post_list';
$route['current-affairs-category'] = 'User/current_affairs_category';
$route['current-affairs-post-list'] = 'User/current_affairs_post_list';
$route['results-post-list'] = 'User/results_post_list';
$route['questionnaire-post-list'] = 'User/questionnaire_post_list'; 
$route['instant-jobs-list'] = 'User/instant_jobs_list';
$route['add-wishlist'] = 'User/add_wishlist';
$route['wishlist'] = 'User/wishlist';///need to do category table
$route['edit-profile'] = 'User/edit_profile';
$route['user-like-story'] = 'User/user_like_story';
$route['user-unlike-story'] = 'User/user_unlike_story';
$route['post_likes_count'] = 'User/post_likes_count';////   
$route['user-comment-story'] = 'User/user_comment_story';
$route['post-comments'] = 'User/post_comments';
$route['verifyemail'] = 'User/verifyemail';///////
$route['add-books-post'] = 'User/add_books_post';
$route['book-list'] = 'User/book_list';
$route['my-post'] = 'User/my_post';
$route['delete-post'] = 'User/user_delete_story';
$route['user-notifications'] = 'User/user_notifications';
$route['user-feedback'] = 'User/user_feedback';
$route['user-report-post'] = 'User/user_report_post';
$route['user-edit-government-post'] = 'User/user_edit_government_post';
$route['user-edit-private-post'] = 'User/user_edit_private_post';
$route['user-edit-book'] = 'User/user_edit_book';
$route['user-edit-questionnaire'] = 'User/user_edit_questionnaire';
$route['user-edit-institute'] = 'User/user_edit_institute';////
$route['user-edit-result'] = 'User/user_edit_result';////
$route['user-edit-video-post'] = 'User/user_edit_video';
$route['user-edit-current-affairs'] = 'User/user_edit_current_affairs';
$route['home-screen-notifications'] = 'User/home_screen_notifications';
$route['post-details-post'] = 'User/post_details';
$route['notification-count'] = 'User/notification_count';
$route['delete-notification'] = 'User/delete_notification';
$route['delete-posts'] = 'User/delete_posts';
$route['view-all-posts'] = 'User/view_all_posts';

$route['delete-images'] = 'User/delete_images';

$route['contactUs'] = 'User/contactUs';
$route['privacy-policy']= 'User/privacy_policy';
$route['terms-and-conditions']='User/terms_and_conditions';

$route['latest_jobs']='User/latest_jobs';
$route['global_search']='User/global_search';
$route['questionnaire_answers_list']='User/questionnaire_answers_list';
$route['questionnaire_answer_submit']='User/questionnaire_answer_submit';
$route['send_message']='User/send_message';
$route['get_chat_count']='User/get_chat_count';
$route['read_chat_count']='User/read_chat_count';
$route['chat_list']='User/chat_list';
$route['delete_account']='User/delete_account';
$route['wishlist_view']= 'User/wishlist_view';
$route['get_chat_count']= 'User/get_chat_count';
$route['chat_read']= 'User/chat_read';
$route['get_response_count']= 'User/get_response_count';
$route['read_chat_count']= 'User/read_chat_count';
$route['read_response_count']= 'User/read_response_count';
$route['unread_chat_responses']= 'User/unread_chat_responses';
$route['clear_notifications']= 'User/clear_notifications';
$route['contact_us_response']= 'User/contact_us_list';
$route['delete_chat']= 'User/delete_chat';
$route['account-delete']= 'User/delete_account';










