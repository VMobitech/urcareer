<?php


	session_start();
	
	//Included Files
	
	include("class/admin.php");	
	include("class/dbConnection.php");


	//Retrieving Session Variable
	
	if(isset($_SESSION["adminId"]))
	{
		
		$adminId = $_SESSION["adminId"];
		
		
	}
	else
	{
		$_SESSION['message'] = "Unauthorized access prohibited";
		header('Location:index.php');
	}
	
	$title = 'Admin | Chat View';
	
	if(isset($_SESSION['success']))
	{
		$success = $_SESSION['success'];		
	}
	
	if(isset($_SESSION['failure']))
	{
		$failure = $_SESSION['failure'];	
	}
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
?>

	

      <!--------------------------
        | Your Page Content Here |
        -------------------------->
	
			
			
<div class="modal fade bd-chat-modal-lg" tabindex="-1" id="modal-default1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content" style="box-shadow: none;">
            <div class="modal-header">
                <h4 class="modal-title"><b id="post_name"></b></h4>
                <div class="row">
                    <div class="col-md-4">
                        <button type="button" class="btn btn-primary refresh-btn" data-prodId=""><i style="font-size:20px" class="fa">&#xf021;</i></button>
                    </div>
                    <div class="col-md-8">
                        <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </div>
            <div class="modal-body" style="padding: 0px !important;">
                <div id="chat">
                    <section class="message-area">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="chat-area">
                                        <div class="chatlist">
                                            <div class="modal-dialog-scrollable">
                                                <div class="modal-content" style="box-shadow: none !important">
                                                    <div class="modal-body" style="padding:0px !important">
                                                        <div class="chat-lists">
                                                            <div class="tab-content" id="myTabContent">
                                                                <div class="tab-pane fade show active" id="Open" role="tabpanel" aria-labelledby="Open-tab">
                                                                    <!-- chat list items -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="chatbox none">
                                            <div class="modal-dialog-scrollable">
                                                <div class="modal-content" style="box-shadow: none;">
                                                    <div class="msg-head">
                                                        <div class="row">
                                                            <div class="col-8">
                                                                <div class="d-flex align-items-center">
                                                                    <span class="chat-icon"><img class="img-fluid" src="https://mehedihtml.com/chatbox/assets/img/arroleftt.svg" alt="image title"></span>
                                                                    <div class="flex-shrink-0" id="user_imagep">
                                                                        <!-- User Image -->
                                                                    </div>
                                                                    <div class="flex-grow-1 ms-3 ml-1">
                                                                        <h3 id="user_namep" style="font-family: system-ui;"></h3>
                                                                        <p id="user_mobip" style="font-family: system-ui;"></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-body" style="border-left: 1px solid #eceff1;">
                                                        <div class="msg-body">
                                                            <ul id="demo">
                                                                <li>
                                                                    <!-- Messages -->
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>

		
  


<script>


//event listener for chat 
$(document).on("click", ".chat", function () {

 var postId = $(this).data('post_id');
    console.log(postId);
    fetchChatConversation(post_id);
})

// chat code
function formatRelativeTime(timestamp, isSender) {
    const now = new Date();
    const messageTime = new Date(timestamp);

    // Calculate time difference in seconds
    const timeDifference = Math.abs(now - messageTime) / 1000;
    const secondsDifference = Math.floor(timeDifference);

    // Calculate day difference
    const dayDifference = Math.floor(secondsDifference / (3600 * 24));

    // Define variable to hold formatted time
    let formattedTime = '';

    if (dayDifference === 0) {
        if (secondsDifference < 60) {
            // Less than a minute
            formattedTime = secondsDifference + ' seconds ago';
        } else if (secondsDifference < 3600) {
            // Less than an hour
            const minutes = Math.floor(secondsDifference / 60);
            formattedTime = minutes + ' minutes ago';}
            else if (secondsDifference < 86400) {
    // Less than a day (24 hours)
            const hours = Math.floor(secondsDifference / 3600);
            formattedTime = hours + ' hours ago';
        } else {
            // Display "Today at HH:MM AM/PM" if the message is from the sender
            if (isSender) {
                formattedTime = 'Today at ' + new Date(timestamp).toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
            } else {
                // If the message is from the receiver, simply display the date
                formattedTime = messageTime.toLocaleDateString('en-US');
            }
        }
    } else if (dayDifference === 1) {
        formattedTime = 'Yesterday';
    } else {
        formattedTime = dayDifference + ' days ago';
    }

    return formattedTime;
}





//1247 rithik


// Define a function to fetch chat conversation based on product ID
function fetchChatConversation(postId) {
    $.ajax({
        url: 'get_chat_conversation',
        type: 'POST',
        data: { post_id: postId }, 
        success: function (response) {
            alert(response);
            if (response.status === 200) {
                var user_details = response.data;
                $('#post_name').text(user_details[2].product_name);

                $('#Open').empty();

                if (user_details.length > 0) {
                    user_details.forEach(function (value) {
                        var unreadCountMessage = value.unread_count > 0 ? "(" + value.unread_count + " unread)" : "";
                        
                        // Get the relative time message
                        var relativeTimeMessage = formatRelativeTime(value.last_message_timestamp);
                        var userHtml = "<div class='chat-list'>" +
                            "<a href='#' class='d-flex align-items-center chattt' id='" + value.chat_id + "'>" +
                            "<div class='flex-shrink-0' id='user_image'>" +
                            "<img src='" + getImageUrl(value.image) + "' width='50px' height='50px' style='border-radius:50px'>" +
                            "</div>" +
                            "<div class='flex-grow-1 ms-3'>" +
                            "<h3>" + value.username +  "</h3>" + 
                            "<p>" + value.mobile + " - " + relativeTimeMessage + "</p>" +

                             // Display relative time message
                            "<input type='hidden' id='receiver_id' value='" + value.receiver_id + "'>" +
                            "</div>" +
                            "</a>" +
                            "</div>";
                        
                            $('#product_name').text(value.name);
                        var image_ur = 'https://tradex.market/admin/uploads/images/Nodata.png';
                        var noDataHtml = "<li><p style='background:#fff !important'><img  src='" + image_ur + "' alt='' width='297px' height='297px' style='margin-top:50px; margin-left: 25px'></p></li>";
                        $('#demo').html(noDataHtml);
                        $('#user_imagep').html('')
                        $('#user_namep').text('')
                        $('#user_mobip').text('')
                        
                        $('#Open').append(userHtml);
                    });
                } else {
                    var image_url = 'https://tradex.market/admin/uploads/images/tradexlogo.png';
                    var noDataHtml = "<div class='user-details'><img src='" + image_url + "' alt='' width='50px' height='50px' style='border-radius:50px'></div>";
                    $('#Open').html(noDataHtml);
                }
            } else {
                clearUserData();
            }
        },
        error: function (xhr, status, error) {
            alert(xhr.responseText);
        }
    });
}




//event listener for refresh
$(document).on("click", ".btn-primary", function () {
    
    var postId = $('.chat').data('post_id');
    console.log(postId);
    fetchChatConversation(postId);
});




//event listener for chat list
$(document).on("click", ".chat-list a", function () {
    var chat_id = $(this).attr("id");
    

    if (chat_id != "") {
        $.ajax({
            url: '<?php echo SITE_URL;?>get_chat_responses',
            type: 'POST',
            data: { chat_id: chat_id },
            dataType: "json",
            success: function (response) {
                var data = response.data;
                var receiver_id = $('#receiver_id').val();
                var html = '';

                if (response.status == 200) {
                    // Call the PHP function to mark messages as read
                   
                    // Display messages in the chat window
                    for (var i = 0; i < data.length; i++) {
                        var currentObject = data[i];
                        $('#user_namep').text(currentObject.username)
                        $('#user_mobip').text(currentObject.mobile)
                        const d = new Date(currentObject.datetime);
                        var formattedTime = d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: true });

                        if (currentObject.image != null) {
                            $('#user_imagep').html('<img src="' + getImageUrl(currentObject.image) + '" width="50px" height="50px" style="border-radius:50px">')
                        } else {
                            $('#user_imagep').html('<img src="' + getImageUrl(currentObject.image) + '" width="50px" height="50px" style="border-radius:50px">')
                        }

                        if (currentObject.sender_id != "") {
                            if (receiver_id == currentObject.sender_id) {
                                html += "<li class='repaly'>" + "<p>" + currentObject.sender + "</p>" + "<span class='time'>" + formattedTime + "</span>" + "</li>";

                            } else {
                                html += "<li class='sender'>" + "<p>" + currentObject.receiver + "</p>" + "<span class='time'>" + formattedTime + "</span>" + "</li>";
                            }
                        } else {
                            $('#reply_message').text('');
                        }
                    }
                    $('#demo').html(html);
                } else {
                    var image_ur = 'https://tradex.market/admin/uploads/images/tradexlogo.png';
                    $('#demo').html("<li>" + "<p style='background:#fff !important'>" + '<img  src="' + image_ur + '" alt="" width="276px" height="158px" style="margin-top:100px;margin-left: 25px" >' + "</p>" + "</li>");
                }
            },
            error: function (xhr, status, error) {
                alert('error');
            }
        });
    }
});
$(".chat-icon").click(function () {
    $(".chatbox").removeClass('showbox');
});


</script>




