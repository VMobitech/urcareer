<?php
date_default_timezone_set('Asia/Kolkata');



	class admin
	{
		public function checkEmail($email,$con)
		{
			$sql1 = "select count(*) from tb_admin where email = '".$email."'";
			$recordSet1 = mysqli_query($con,$sql1);
			while($row1 = mysqli_fetch_array($recordSet1))
			{
				$count1 = $row1[0];
			}
			if($count1 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
        public function checkAdminDetails($email, $password, $rememberMe, $con)
        {
            // Check if the email exists in the database
            $emailExistence = $this->checkEmail($email, $con);
            // print_r($rememberMe);die;
            if ($emailExistence) {
                // Retrieve the password for the given email
                $sql2 = "SELECT password FROM tb_admin WHERE email = '".$email."'";
                $recordSet2 = mysqli_query($con, $sql2);
                
                while ($row2 = mysqli_fetch_array($recordSet2)) {
                    $dbPassword2 = $row2[0];
                }
                
                // Compare the provided password with the database password
                if ($dbPassword2 == sha1($password)) {
                    // $passs = "rithik234#$#@";
                    // print_r(sha1($passs));die;
                    
                    // If "Remember Me" is checked, set cookies
                    if ($rememberMe) {
                        $cookieTime = time() + (86400 * 30); // Set cookie to expire in 30 days
                        setcookie('admin_email', $email, $cookieTime, "/");
                        setcookie('admin_password', sha1($password), $cookieTime, "/");
                    }
                    return "correct";
                } else {
                    return "Incorrect Password";
                }
            } else {
                return "Email Does not Exist";
            }
        }

		
		public function getAdminId($email,$con)
		{
			$sql3 = "select admin_id from tb_admin where email = '".$email."'";
			$recordSet3 = mysqli_query($con,$sql3);
			while($row3 = mysqli_fetch_array($recordSet3))
			{
				$adminId3 = $row3[0];
			}
			return $adminId3;
		}
		
		public function getAdminDetails($adminId,$con)
		{
			$sql4 = "select * from tb_admin where admin_id = $adminId";
			$recordSet4 = mysqli_query($con,$sql4);
			return $recordSet4;
		}
		public function getstatewisecount($con) {
            $sql = "SELECT s.state, COUNT(u.user_id) AS user_count
                    FROM tb_user u
                    JOIN tb_state_list s ON u.state_id = s.state_id
                    GROUP BY s.state
                    ORDER BY s.state";
        
            $result = mysqli_query($con, $sql);
            $data = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        
            // Convert data to JSON
            return json_encode($data);
        }

public function getCategoryWiseCount($con) {
    $counts = array();

    for ($i = 1; $i < 10; $i++) {
        $category_table = ''; // Initialize $category_table variable

        switch ($i) {
            case 1: // Government Jobs
                $category_table = 'tb_government_jobs';
                break;
            case 2: // Private Jobs
                $category_table = 'tb_private_jobs';
                break;
            case 3: // Institution Jobs
                $category_table = 'tb_institute';
                break;
             case 4: // Books
                $category_table = 'tb_books_post';
                break;
            case 5: // Videos
                $category_table = 'tb_videos';
                break;
            case 6: // Current Affairs
                $category_table = 'tb_current_affairs';
                break;
            case 7: // Results
                $category_table = 'tb_results';
                break;
            case 8: // Questionnaire
                $category_table = 'tb_questionnaire';
                break;
            case 9: // Instant Jobs
                $category_table = 'tb_instant_jobs';
                break;
            default:
                // Handle default case
                break;
        }

$sql = "SELECT COUNT(*) AS count, tb_category.category_name  
        FROM $category_table 
        INNER JOIN tb_category ON $category_table.category_id = tb_category.category_id 
        WHERE $category_table.status = 1
        GROUP BY tb_category.category_name";

                $result = mysqli_query($con, $sql);

        if ($result) {
            // Fetch the count
            $row = mysqli_fetch_assoc($result);
            //  echo "Last executed query: " . $con->last_query;
            
            // print_r($row);
            // print_r($row);die;
            $count = $row['count'];
            $category_name= $row['category_name'];
            

            // Free result set
            mysqli_free_result($result);

            // Store the count in the array
            $counts[] = array("category" => $category_name, "count" => $count);
        } else {
            // Handle the case where the query fails
            $counts[] = array("category" => $category_name, "count" => false);
        }
    }

    // Return the counts for all categories
        return json_encode($counts);
}


		
public function get_bar_users($con) {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    

    $time_filter = '';
    if (!empty($start_date) && !empty($end_date)) {
        // If end date is provided, include data within the date range
        $time_filter = "AND created_time BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'";
    }

    // Query to get the total count of users from India
    $query = "
        SELECT 
            COUNT(*) AS Users_count
        FROM 
            tb_user 
         $time_filter
    ";
    $result = mysqli_query($con, $query);
    $totalCount = mysqli_fetch_assoc($result)['Users_count'];
    

  
    // Query to get the count of users based on state
    $sql = "
        SELECT 
            state,
            COUNT(*) AS state_count
        FROM 
            tb_user 
        WHERE 
            1=1 $time_filter
        GROUP BY 
            state
    ";

    $result = mysqli_query($con, $sql);
    $stateData = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $stateData[] = $row;
    }

    // Send the query result along with total counts of users from India and UAE as JSON response
    $response = array(
        'totalCount' => $totalCount,
        'stateData' => $stateData
    );

    header('Content-Type: application/json');
    return json_encode($response);
    
}

		
		public function setPassword($adminId,$newPassword,$con)
		{
			$sql5 = "update tb_admin set password = '".$newPassword."',modified_time = now() where admin_id = $adminId";
		
			$rowsAffected5 = mysqli_query($con,$sql5);
			if($rowsAffected5 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function getFaqs($con)
		{
			$sql6 = "select * from faq order by faq_id asc";
			$recordSet6 = mysqli_query($con,$sql6);
			return $recordSet6;
		}
		
		public function insertFAQ($question,$answer,$con)
		{
			$sql7 = "insert into faq(question,answer,created_time) values ('".$question."','".$answer."',now())";
			$rowsAffected7 = mysqli_query($con,$sql7);
			if($rowsAffected7 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function updateFAQ($faqId,$question,$answer,$con)
		{
			$sql8 = "update faq set question = '".$question."',answer = '".$answer."',modified_time = now() where faq_id = $faqId";
			$rowsAffected8 = mysqli_query($con,$sql8);
			if($rowsAffected8 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function deleteFAQ($faqId,$con)
		{
			$sql9 = "delete from faq where faq_id = $faqId";
			$rowsAffected9 = mysqli_query($con,$sql9);
			if($rowsAffected9 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
// 		public function getAllCountries($con)
// 		{
// 			$sql10 = "select * from countries order by country_name ASC";
// 			$recordSet10 = mysqli_query($con,$sql10);
// 			return $recordSet10;
// 		}
		
		public function insertCountry($country,$con)
		{
			$sql11 = "insert into countries(country_name,date_time) values('".$country."',now())";
			
			$rowsAffected11 = mysqli_query($con,$sql11);
			if($rowsAffected11 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function updateCountry($countryId,$country,$con)
		{
			$sql12 = "update countries set country_name = '".$country."',updated_on = now() where country_id = $countryId";
			$rowsAffected12 = mysqli_query($con,$sql12);
			if($rowsAffected12 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function deleteCountry($countryId,$con)
		{
			$sql13 = "delete from countries where country_id = $countryId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteUser($userId,$con)
		{
			$sql13 = "delete from tb_user where user_id = $userId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteGovtJob($jobId,$con)
		{
			$sql13 = "delete from tb_government_jobs where govt_job_id = $jobId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deletePvtJob($jobId,$con)
		{
			$sql13 = "delete from tb_private_jobs where private_job_id = $jobId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteInst($jobId,$con)
		{
			$sql13 = "delete from tb_institute where institute_id = $jobId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteBook($jobId,$con)
		{
			$sql13 = "delete from tb_books_post where book_id = $jobId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteVideo($jobId,$con)
		{
			$sql13 = "delete from tb_videos where video_id = $jobId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteCA($jobId,$con)
		{
			$sql13 = "delete from tb_current_affairs where current_affairs_id = $jobId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteResults($jobId,$con)
		{
			$sql13 = "delete from tb_results where results_id = $jobId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteQues($jobId,$con)
		{
			$sql13 = "delete from tb_questionnaire where questionnaire_id = $jobId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteInsta($jobId,$con)
		{
			$sql13 = "delete from tb_instant_jobs where instant_job_id = $jobId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteInstituteCourse($courseId,$con)
		{
			$sql13 = "delete from tb_courses_offered where course_id = $courseId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteQualification($qualificationId,$con)
		{
			$sql13 = "delete from tb_qualifications where qualification_id = $qualificationId";
			$rowsAffected13 = mysqli_query($con,$sql13);
			if($rowsAffected13 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function getAllStates($con)
		{
			//$sql14 = "select a.country_id,a.country_name,b.state_id,b.state from countries a INNER JOIN states b ON a.country_id = b.country_id ORDER BY a.country_name ASC";
			$sql14 = "select * from tb_state_list order by state ASC";
			$recordSet14 = mysqli_query($con,$sql14);
			return $recordSet14;
			
		}
		public function check_state($state,$con)
         {
             $sql1 = "select count(*) from tb_state_list where state = '".$state."' "; 
             $recordSet1 = mysqli_query($con,$sql1); 
             while($row1 = mysqli_fetch_array($recordSet1))
             {
                $count1 = $row1[0];
             }
             if($count1 > 0)
             {
                return true;
             }
             else
             {
                return false;
             }
         }
		public function insertState($state,$con)
		{
			$sql15 = "insert into tb_state_list(state,created_datetime) values('".$state."',now())";
		     $rowsAffected15 = mysqli_query($con,$sql15);
			if($rowsAffected15 > 0)
			{
				return true;
			}
			else
			{
				return false;
			} 
		}
		public function updateSubCategory($subCategoryId,$sub_category_name,$description,$final_file,$con)
        {
            
            $sub_category_name = mysqli_real_escape_string($con, $sub_category_name);
            $subCategoryId = mysqli_real_escape_string($con, $subCategoryId);


            $sql16 = "update tb_sub_category set sub_category_description = '$description', sub_category_name = '$sub_category_name',sub_category_image='$final_file'";
            if($final_file!=null){
                $final_file=mysqli_real_escape_string($con,$final_file);
               
            }
            $sql16.="WHERE sub_category_id='$subCategoryId'";
            
             $rowsAffected16 = mysqli_query($con,$sql16);
            //   print_r($this->db->last_query());die;
            if($rowsAffected16 > 0)
            {
                return true;
            }
            else
            {
                return false;
            } 
        }
		
		public function updateState($stateId,$state,$con)
		{
			$sql16 = "update tb_state_list set state = '".$state."',updated_on = now() where state_id = $stateId";
			
			 $rowsAffected16 = mysqli_query($con,$sql16);
			if($rowsAffected16 > 0)
			{
				return true;
			}
			else
			{
				return false;
			} 
		}
		public function deleteSubCategory($subCategoryId,$con)
		{
			$sql17 = "delete from tb_sub_category where sub_category_id = $subCategoryId";
			$rowsAffected17 = mysqli_query($con,$sql17);
			if($rowsAffected17 > 0)
			{
				return true;
			}
			else
			{
				return false;
			} 
		}
		public function deleteState($stateId,$con)
		{
			$sql17 = "delete from tb_state_list where state_id = $stateId";
			$rowsAffected17 = mysqli_query($con,$sql17);
			if($rowsAffected17 > 0)
			{
				return true;
			}
			else
			{
				return false;
			} 
		}
		
		public function getStatesByCountry($countryId,$con)
		{
			$sql18 = "select state_id,state from states where country_id = $countryId ORDER BY state ASC";
			$recordSet18 = mysqli_query($con,$sql18);
			return $recordSet18;
		}
		public function getSubCategoryByCategory($category_id,$con)
		{
			$sql18 = "select sub_category_id,sub_category_description,sub_category_name from tb_sub_category where category_id = $category_id ORDER BY sub_category_name ASC";
		
			$recordSet18 = mysqli_query($con,$sql18); 
			return $recordSet18;
		}
		
		public function getAllCities($con)
		{
			$sql14 = "select s.state_id,s.state,c.city from cities c 
			INNER JOIN states s ON c.state_id = s.state_id ORDER BY a.country_name ASC";
			$recordSet14 = mysqli_query($con,$sql14);
			return $recordSet14;
			
		}
		public function getCitiesByState($stateId,$con)
		{
		    //print_r($stateId); die;
			$sql18 = "select city_id,city from cities where state_id = $stateId ORDER BY city ASC";
			$recordSet18 = mysqli_query($con,$sql18); 	//print_r($recordSet18); die; 
			return $recordSet18;
		}
		public function check_city($stateId,$city,$con)
         {
             $sql1 = "select count(*) from tb_city_list where state_id = '".$stateId."' and city_name = '".$city."' ";
             $recordSet1 = mysqli_query($con,$sql1);
             while($row1 = mysqli_fetch_array($recordSet1))
             {
                $count1 = $row1[0];
             }
             if($count1 > 0)
             {
                return true;
             }
             else
             {
                return false;
             }
         }
		public function insertCity($stateId,$city,$con)
		{
			$sql19 = "insert into tb_city_list(state_id,city_name,created_datetime) values ($stateId,'".$city."',now())";
			
			$rowsAffected19 = mysqli_query($con,$sql19);
			if($rowsAffected19 > 0)
			{
				return true;
			}
			else
			{
				return false;
			} 
		}
		
		public function updateCity($cityId,$city,$con)
		{
			$sql20 = "update tb_city_list set city_name = '".$city."',created_datetime = now() where city_id = $cityId";
			//print_r($sql20); die;
			$rowsAffected20 = mysqli_query($con,$sql20);
			if($rowsAffected20 > 0)
			{
				return true;
			}
			else
			{
				return false;
			} 
		}
		
		public function deleteCity($cityId,$con)
		{
			$sql21 = "delete from tb_city_list where city_id = $cityId";
			$rowsAffected21 = mysqli_query($con,$sql21);
			if($rowsAffected21 > 0)
			{
				return true;
			}
			else
			{
				return false;
			} 
		}
		public function deleteCategory($categoryId,$con)
		{
		    $sql="delete from tb_category where category_id=$categoryId";
		    $rowsaffected=mysqli_query($con,$sql);
		    if($rowsaffected>0)
		    {
		        return true;
		    }
		    else
		    {
		        return false;
		    }
		}
		
		public function updateProfile($name,$email,$mobile,$con,$adminId)
		{
			$sql16 = "update tb_admin set name = '".$name."',email = '".$email."',mobile = '".$mobile."',modified_time = now() where admin_id = $adminId";
		     $rowsAffected16 = mysqli_query($con,$sql16);
			if($rowsAffected16 > 0)
			{
				return true;
			}
			else
			{
				return false;
			} 
		}
		
		public function getAllCategories($con)
		{
			$sql22 = "select * from tb_category order by category_id ASC";
			$recordSet22 = mysqli_query($con,$sql22);
			return $recordSet22;
		}
		public function getAllSubCategories($con)
		{
			$sql14 = "select a.category_id,a.category_name,b.sub_category_description,b.sub_category_id,b.sub_category_name,sub_category_image 
			from tb_category a
			INNER JOIN tb_sub_category b ON a.category_id = b.category_id WHERE b.status='1' ORDER BY a.category_id ASC,b.sub_category_id ASC
			";
		
			$recordSet14 = mysqli_query($con,$sql14);
			return $recordSet14;
			
		}
		public function getAllCoursesOffered($con)
		{
			$sql14 = "select b.sub_category_id,b.sub_category_name,a.course_id,a.course_name 
			from  tb_sub_category b
			INNER JOIN tb_courses_offered a ON b.sub_category_id = a.sub_category_id ORDER BY b.sub_category_name ASC";
			$recordSet22 = mysqli_query($con,$sql14);
			
			return $recordSet22;
		}
		public function getAllQualifications($con)
		{
			$sql14 = "select c.category_id,c.category_name,b.sub_category_id,b.sub_category_name,a.qualification_id,a.qualification_name 
			from  tb_qualifications a
			left JOIN tb_category c ON a.category_id = c.category_id 
			left JOIN tb_sub_category b ON a.sub_category_id = b.sub_category_id 
			ORDER BY b.sub_category_name ASC";
			$recordSet22 = mysqli_query($con,$sql14);
			
			return $recordSet22;
			
			/*select a.qualification_id,a.qualification_name,c.category_id,c.category_name,b.sub_category_id,b.sub_category_name 
			from  tb_qualifications a
			left JOIN tb_category c ON a.category_id = c.category_id 
			left JOIN tb_sub_category b ON a.category_id = b.category_id 
			ORDER BY a.qualification_name ASC*/
		}
		public function getGovtPrvtCategories($con)
		{
	    	$sql22 = "select * from tb_category WHERE `category_id` IN (1,2) order by category_name ASC";
			$recordSet22 = mysqli_query($con,$sql22);
			return $recordSet22;
		}
		public function getAllInstitute_categories($con)
		{
	    	$sql22 = "select * from tb_sub_category where category_id = '3' order by sub_category_name ASC";
			$recordSet22 = mysqli_query($con,$sql22);
			return $recordSet22;
		}
		
		
		public function check_institute_course($sub_category_id,$texCourse,$con)
          {
             $sql1 = "select count(*) from tb_courses_offered where sub_category_id = '".$sub_category_id."' and course_name = '".$texCourse."' ";
             $recordSet1 = mysqli_query($con,$sql1);
             while($row1 = mysqli_fetch_array($recordSet1))
             {
                $count1 = $row1[0];
             }
             if($count1 > 0)
             {
                return true;
             }
             else
             {
                return false;
             }
          }
		
		public function insertInstituteCoursesOffered($sub_category_id,$texCourse,$con)
		{
			$sql23 = "insert into tb_courses_offered(sub_category_id,course_name,created_datetime) values('".$sub_category_id."','".$texCourse."',now())";
			
			$rowsAffected23 = mysqli_query($con,$sql23);
			if($rowsAffected23 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function insertQualification($category_id,$sub_category_id,$qualification_name,$con)
		{
			$sql23 = "insert into tb_qualifications(qualification_name,category_id,sub_category_id,created_datetime) values('".$qualification_name."','".$category_id."','".$sub_category_id."',now())";
			
			$rowsAffected23 = mysqli_query($con,$sql23);
			if($rowsAffected23 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function updateInstituteCoursesOffered($courseId,$course_name,$con)
		{
			$sql24 = "update tb_courses_offered set course_name = '".$course_name."',modified_datetime = now() where course_id = $courseId";
			$rowsAffected24 = mysqli_query($con,$sql24);
			if($rowsAffected24 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function updateQualification($QualificationId,$Qualification_name,$con)
		{
			$sql24 = "update tb_qualifications set qualification_name = '".$Qualification_name."' where qualification_id = $QualificationId";
			$rowsAffected24 = mysqli_query($con,$sql24);
			if($rowsAffected24 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function deleteIndustry($industryId,$con)
		{
			$sql25 = "delete from industry where industry_id = $industryId";
			$rowsAffected25 = mysqli_query($con,$sql25);
			if($rowsAffected25 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function getAllSkills($con)
		{
			$sql26 = "select * from skills order by skill_name ASC";
			$recordSet26 = mysqli_query($con,$sql26);
			return $recordSet26;
		}
		
		public function insertSkill($skill,$con)
		{
			$sql27 = "insert into skills(skill_name,created_time) values('".$skill."',now())";
			
			$rowsAffected27 = mysqli_query($con,$sql27);
			if($rowsAffected27 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function updateSkill($skillId,$skill,$con)
		{
			$sql28 = "update skills set skill_name = '".$skill."',modified_time = now() where skill_id = $skillId";
			$rowsAffected28 = mysqli_query($con,$sql28);
			if($rowsAffected28 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function deleteSkill($skillId,$con)
		{
			$sql29 = "delete from skills where skill_id = $skillId";
			$rowsAffected29 = mysqli_query($con,$sql29);
			if($rowsAffected29 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function insertSubCategory($categoryId, $sub_category_name, $final_file, $con)
        {
            $sql15 = "INSERT INTO tb_sub_category (
                category_id,
                sub_category_name,
                sub_category_image,
                created_datetime
            ) VALUES (
                $categoryId,
                '$sub_category_name',
                '$final_file',
                NOW()
            )";
            
            $rowsAffected15 = mysqli_query($con, $sql15);
            if ($rowsAffected15 > 0) {
                return true;
            } else {
                return false;
            }
        }
		/////////////////////////////////////////////////////
		public function deactive_user($user_id,$con)
		{
			$sql24 = "update tb_user set status = '2' where user_id = $user_id";
			$rowsAffected24 = mysqli_query($con,$sql24);
			if($rowsAffected24 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function active_user($user_id,$con)
		{
			$sql24 = "update tb_user set status = '1' where user_id = $user_id";
			$rowsAffected24 = mysqli_query($con,$sql24);
			if($rowsAffected24 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function approvegovernmentPost($postId,$con)
		{
		   mysqli_set_charset($con, "utf8mb4");
            $currentDateTime = date("Y-m-d H:i:s");
            
		     $sql54 = "select a.govt_job_id,a.job_title,a.job_description,a.status,d.category_id,d.category_name,b.sub_category_id,b.sub_category_name,c.user_id,c.email_id,c.full_name,c.device_type,c.device_token  
		     from tb_government_jobs a 
		     INNER JOIN tb_category d ON a.category_id = d.category_id 
		     INNER JOIN tb_sub_category b ON a.sub_category_id = b.sub_category_id 
		     INNER JOIN tb_user c ON c.user_id = a.user_id 
		     WHERE a.govt_job_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		       
		      $govt_job_id = $row54['govt_job_id'];
		      $job_title = $row54['job_title'];
		      
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      $job_description = $row54['job_description'];
		      $category_name     = $row54['category_name'];
		      $sub_category_name = $row54['sub_category_name'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			$subject = "Government Post Approved Email"; 
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Approved Successfully.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$job_title.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>job description:</th><td> '.$job_description.' </td> 
                                        </tr> 
                                        <tr> 
                                            <th>sub category name:</th><td> '.$sub_category_name.' </td> 
                                        </tr> 
                                    </table> 
                                </body> 
                                </html>';  
    			   
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			  
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_government_jobs set status = 1,modified_time = now() where govt_job_id = $postId";
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
                        $body = $job_title.' has been Approved Successfully';
		                $params = [
                                'title'     => $category_name,
                                'body'      => $body,
                                'post_id' => $govt_job_id,
                                'category_id' =>$category_id, 
                                'sub_category_id' =>$sub_category_id,
                                'type' => 3,
                                'sound' =>'default',
                                'direction'=>'category'
                                
                                 
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens),                   
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        // //   print_r(json_encode($fields)); die;
                        //     curl_close($ch);//echo $result; die;

                        // --- Replace old FCM block with this ---
                        $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                        // log_message('error', 'Firebase Key Path: ' . $serviceAccountFile);
                        
                        if (file_exists($serviceAccountFile)) {
                            $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                            $projectId = $serviceAccount['project_id'];
                        
                            // --- Create JWT ---
                            $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                            $now = time();
                            $claim = [
                                'iss' => $serviceAccount['client_email'],
                                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                'aud' => 'https://oauth2.googleapis.com/token',
                                'iat' => $now,
                                'exp' => $now + 3600
                            ];
                        
                            $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                            $base64UrlClaim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                            openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                            $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                            // --- Get Access Token ---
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
                            // log_message('error', 'Access Token Response: ' . json_encode($tokenResponse));
                        
                            if ($accessToken && $deviceTokens) {
                                $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                $notification = [
                                    'message' => [
                                        'token' => $deviceTokens,
                                        'notification' => [
                                            'title' => $category_name,
                                            'body'  => $body
                                        ],
                                        'data' => [
                                            'post_id' => $govt_job_id,
                                            'category_id' => $category_id,
                                            'sub_category_id' => $sub_category_id,
                                            'type' => '3',
                                            'direction' => 'category'
                                        ]
                                    ]
                                ];
                        
                                // log_message('error', 'Push Token Used: ' . $deviceTokens);
                        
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
                                $result = curl_exec($ch);
                                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                // log_message('error', 'FCM HTTP Code: ' . $httpCode);
                                // log_message('error', 'FCM Response: ' . $result);
                                curl_close($ch);
                            } else {
                                log_message('error', 'Firebase access token or device token missing');
                            }
                        } else {
                            log_message('error', 'Firebase key file not found at: ' . $serviceAccountFile);
                        }

		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,type,category_id,sub_category_id,created_datetime) values('$user_id','$category_name','$body','$govt_job_id','3','$category_id','$sub_category_id','$currentDateTime')";
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		
		public function rejectGovernmentPost($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");
		                $currentDateTime = date("Y-m-d H:i:s");

		     $sql54 = "select a.govt_job_id,a.job_title,a.job_description,a.status,d.category_id,d.category_name,b.sub_category_id,b.sub_category_name,c.user_id,c.email_id,c.full_name,c.device_type,c.device_token  
		     from tb_government_jobs a 
		     INNER JOIN tb_category d ON a.category_id = d.category_id 
		     INNER JOIN tb_sub_category b ON a.sub_category_id = b.sub_category_id 
		     INNER JOIN tb_user c ON c.user_id = a.user_id 
		     WHERE a.govt_job_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		       
		      $govt_job_id = $row54['govt_job_id'];
		      $job_title = $row54['job_title'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      $job_description = $row54['job_description'];
		      $category_name     = $row54['category_name'];
		      $sub_category_name = $row54['sub_category_name'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			$subject = "Government Post Rejected Email"; 
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Rejected.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$job_title.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>job description:</th><td> '.$job_description.' </td> 
                                        </tr> 
                                        <tr> 
                                            <th>sub category name:</th><td> '.$sub_category_name.' </td> 
                                        </tr> 
                                    </table> 
                                </body> 
                                </html>';  
    			   
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			  
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_government_jobs set status = 2,modified_time = now() where govt_job_id = $postId";
		            $rowsAffected57 = mysqli_query($con,$sql57);
        			     $body = $job_title.' post has been Rejected';
		                $params = [
                                'title'     => $category_name,
                                'body'      => $body,
                                'post_id' => $govt_job_id,
                                'category_id' =>$category_id, 
                                'sub_category_id' =>$sub_category_id,
                                 'sound' =>'default',
                                 'direction'=>'category'

                            
                                                       ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens)  ,                           //'badge'=>"1",
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        //   # print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
                        
                        // --- Replace old FCM block with this ---
                        $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                        // log_message('error', 'Firebase Key Path: ' . $serviceAccountFile);
                        
                        if (file_exists($serviceAccountFile)) {
                            $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                            $projectId = $serviceAccount['project_id'];
                        
                            // --- Create JWT ---
                            $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                            $now = time();
                            $claim = [
                                'iss' => $serviceAccount['client_email'],
                                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                'aud' => 'https://oauth2.googleapis.com/token',
                                'iat' => $now,
                                'exp' => $now + 3600
                            ];
                        
                            $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                            $base64UrlClaim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                            openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                            $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                            // --- Get Access Token ---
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
                            // log_message('error', 'Access Token Response: ' . json_encode($tokenResponse));
                        
                            if ($accessToken && $deviceTokens) {
                                $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                $notification = [
                                    'message' => [
                                        'token' => $deviceTokens,
                                        'notification' => [
                                            'title' => $category_name,
                                            'body'  => $body
                                        ],
                                        'data' => [
                                            'post_id' => $govt_job_id,
                                            'category_id' => $category_id,
                                            'sub_category_id' => $sub_category_id,
                                            'type' => '3',
                                            'direction' => 'category'
                                        ]
                                    ]
                                ];
                        
                                // log_message('error', 'Push Token Used: ' . $deviceTokens);
                        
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
                                $result = curl_exec($ch);
                                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                // log_message('error', 'FCM HTTP Code: ' . $httpCode);
                                // log_message('error', 'FCM Response: ' . $result);
                                curl_close($ch);
                            } else {
                                log_message('error', 'Firebase access token or device token missing');
                            }
                        } else {
                            log_message('error', 'Firebase key file not found at: ' . $serviceAccountFile);
                        }
		          
		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,type,category_id,sub_category_id,created_datetime) values('$user_id','$category_name','$body','$govt_job_id','3','$category_id','$sub_category_id', '$currentDateTime' );
";
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
			
// 		public function getGovernmentDetailsById($postId,$con)
// 		{
// 			$sql55 = "select a.govt_job_id,a.job_title,a.no_of_vacancies,a.qualification_ids,a.job_url,a.job_description,a.display_image, b.category_name,c.sub_category_name,a.status as job_status,a.created_datetime,d.full_name,d.email_id,d.phone_number
//                         from tb_government_jobs a 
//                         INNER JOIN tb_category b ON a.category_id = b.category_id 
//                         INNER JOIN tb_sub_category c ON a.sub_category_id =                       
//                         INNER JOIN tb_user d ON a.user_id = d.user_id 
//                          where a.govt_job_id = $postId GROUP BY a.govt_job_id ORDER BY a.created_datetime DESC";
// 			$recordSet55 = mysqli_query($con,$sql55);
// 			return $recordSet55;
// 		}
		//
		public function getGovernmentDetailsById($postId,$con)
		{
		    mysqli_set_charset($con, "utf8mb4");

			$sql55 = "select a.govt_job_id,a.job_title,a.no_of_vacancies,a.qualification_ids,a.job_url,a.job_description,a.display_image, b.category_name,c.sub_category_name,a.status as job_status,a.created_datetime,d.full_name,d.email_id,d.phone_number
                        from tb_government_jobs a 
                        INNER JOIN tb_category b ON a.category_id = b.category_id 
                        INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
                        INNER JOIN tb_user d ON a.user_id = d.user_id 
                         where a.govt_job_id = $postId GROUP BY a.govt_job_id ORDER BY a.created_datetime DESC";
			$recordSet55 = mysqli_query($con,$sql55);
			return $recordSet55;
		}
		public function getPrivateDetailsById($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");

			$sql55 = "select a.private_job_id,a.display_image,a.name,a.job_title,a.no_of_vacancies,a.job_location,a.job_type,a.job_description,a.status as job_status,a.created_datetime,d.category_id,d.category_name,b.sub_category_id,b.sub_category_name,c.user_id,c.email_id,c.full_name,c.phone_number,q.qualification_name
		     from tb_private_jobs a 
		     INNER JOIN tb_category d ON a.category_id = d.category_id 
		     INNER JOIN tb_sub_category b ON a.sub_category_id = b.sub_category_id 
		     INNER JOIN tb_qualifications q ON a.qualification_ids = q.qualification_id 
		     
		     INNER JOIN tb_user c ON a.user_id = c.user_id 
		     WHERE a.private_job_id = $postId GROUP BY a.private_job_id ORDER BY a.created_datetime DESC";
			$recordSet55 = mysqli_query($con,$sql55);
			return $recordSet55;
		}
		public function getInstituteDetailsById($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");

			$sql55 = "select a.institute_id,a.institute_name,a.about_institute,a.courses_offered,a.display_image,a.institute_location,a.status as job_status,a.created_datetime,d.category_id,d.category_name,b.sub_category_id,b.sub_category_name,c.user_id,c.email_id,c.full_name,c.phone_number
		     from tb_institute a 
		     INNER JOIN tb_category d ON a.category_id = d.category_id 
		     INNER JOIN tb_sub_category b ON a.sub_category_id = b.sub_category_id 
		     INNER JOIN tb_user c ON a.user_id = c.user_id 
		     WHERE a.institute_id = $postId GROUP BY a.institute_id ORDER BY a.created_datetime DESC";
			$recordSet55 = mysqli_query($con,$sql55);
			return $recordSet55;
		}
		public function getBookDetailsById($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");

			$sql55 = "select a.book_id,a.book_title,a.book_price,a.description,a.location,a.display_image, b.category_name,a.status as job_status,a.created_datetime,d.full_name,d.email_id,d.phone_number
                        from tb_books_post a 
                        INNER JOIN tb_category b ON a.category_id = b.category_id 
                        
                        INNER JOIN tb_user d ON a.user_id = d.user_id 
                         where a.book_id = $postId GROUP BY a.book_id ORDER BY a.created_datetime DESC";
			$recordSet55 = mysqli_query($con,$sql55);
			return $recordSet55;
		}

 public function getBookImageDetailsById($postId, $con)
{
    $sql = "SELECT  image_name
    FROM tb_job_images
    WHERE job_id = $postId
      AND category_id = 4
      AND status = 1";

            
    $recordSet = mysqli_query($con, $sql);
    return $recordSet;
}
// old
//  public function getinstImageDetailsById($postId,$sub_category_id, $con)
// {
//     if($sub_category_id){
//         $sql = "SELECT  image_name
//         FROM tb_job_images
//         WHERE job_id = $postId
//         AND category_id = 3
//         AND sub_category_id= $sub_category_id
//         AND status = 1";
//     }else{
//         $sql = "SELECT  image_name
//         FROM tb_job_images
//         WHERE job_id = $postId
//           AND category_id = 3
          
//           AND status = 1";
//     }
//     $recordSet = mysqli_query($con, $sql);
//     return $recordSet;
// }

// new by nagender
public function getinstImageDetailsById($postId, $sub_category_id, $con)
{
    // Sanitize inputs to prevent SQL injection
    $postId = mysqli_real_escape_string($con, $postId);
    
    // Check if sub_category_id is not empty or null
    if(!empty($sub_category_id)){
        $sub_category_id = mysqli_real_escape_string($con, $sub_category_id);
        $sql = "SELECT image_name
                FROM tb_job_images
                WHERE job_id = '$postId'
                AND category_id = 3
                AND sub_category_id = '$sub_category_id'
                AND status = 1";
    } else {
        $sql = "SELECT image_name
                FROM tb_job_images
                WHERE job_id = '$postId'
                AND category_id = 3
                AND status = 1";
    }
    
    // Use prepared statement for better security
    $recordSet = mysqli_query($con, $sql);
    
    // Check for query execution errors
    if (!$recordSet) {
        throw new Exception("Query failed: " . mysqli_error($con));
    }
    
    return $recordSet;
}



		public function getVideoDetailsById($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");

			$sql55 = "select a.video_id,a.tutorial_name,a.description,a.youtube_url,a.location, b.category_name,s.sub_category_name,a.status as job_status,a.created_datetime,d.full_name,d.email_id,d.phone_number
                        from tb_videos a 
                        INNER JOIN tb_category b ON a.category_id = b.category_id 
                        INNER JOIN tb_sub_category s ON a.sub_category_id = s.sub_category_id 
                        
                        INNER JOIN tb_user d ON a.user_id = d.user_id 
                         where a.video_id = $postId GROUP BY a.video_id ORDER BY a.created_datetime DESC";
			$recordSet55 = mysqli_query($con,$sql55);
			return $recordSet55;
		}
		public function getCurrentAffairsDetailsById($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");

			$sql55 = "select a.current_affairs_id,a.title,a.description,a.job_location,a.url,a.display_image, b.category_name,s.sub_category_name,a.status as job_status,a.created_datetime,d.full_name,d.email_id,d.phone_number
                        from tb_current_affairs a 
                        INNER JOIN tb_category b ON a.category_id = b.category_id 
                        INNER JOIN tb_sub_category s ON a.sub_category_id = s.sub_category_id 
                        
                        INNER JOIN tb_user d ON a.user_id = d.user_id 
                         where a.current_affairs_id = $postId GROUP BY a.current_affairs_id ORDER BY a.created_datetime DESC";
			$recordSet55 = mysqli_query($con,$sql55);
			return $recordSet55;
		}
				public function getResultsDetailsById($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");

			$sql55 = "select a.results_id,a.exam_name,a.results_url,a.description,a.job_location, b.category_name,a.status as job_status,a.created_datetime,d.full_name,d.email_id,d.phone_number
                        from tb_results a 
                        INNER JOIN tb_category b ON a.category_id = b.category_id 
                        
                        INNER JOIN tb_user d ON a.user_id = d.user_id 
                         where a.results_id = $postId GROUP BY a.results_id ORDER BY a.created_datetime DESC";
			$recordSet55 = mysqli_query($con,$sql55);
			return $recordSet55;
		}
			public function getQuestionnaireDetailsById($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");

			$sql55 = "select a.questionnaire_id,a.title,a.url,a.description,a.job_location,a.display_image, b.category_name,s.sub_category_name,a.status as job_status,a.created_datetime,d.full_name,d.email_id,d.phone_number
                        from tb_questionnaire a 
                        INNER JOIN tb_category b ON a.category_id = b.category_id 
                        INNER JOIN tb_sub_category s ON a.sub_category_id = s.sub_category_id 
                        
                        INNER JOIN tb_user d ON a.user_id = d.user_id 
                         where a.questionnaire_id = $postId GROUP BY a.questionnaire_id ORDER BY a.created_datetime DESC";
			$recordSet55 = mysqli_query($con,$sql55);
			return $recordSet55;
		}
			public function getInstaJobsDetailsById($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");

			$sql55 = "select a.instant_job_id,a.display_image, b.category_name,s.sub_category_name,a.status as job_status,a.created_datetime,d.full_name,d.email_id,d.phone_number
                        from tb_instant_jobs a 
                        INNER JOIN tb_category b ON a.category_id = b.category_id 
                        INNER JOIN tb_sub_category s ON a.sub_category_id = s.sub_category_id 
                        
                        INNER JOIN tb_user d ON a.user_id = d.user_id 
                         where a.instant_job_id = $postId GROUP BY a.instant_job_id ORDER BY a.created_datetime DESC";
			$recordSet55 = mysqli_query($con,$sql55);
			return $recordSet55;
		}
		
		// start Private post//
		public function approveprivatePost($postId,$con)
		{            $currentDateTime = date("Y-m-d H:i:s");
		mysqli_set_charset($con, "utf8mb4");


		     $sql54 = "select a.private_job_id,a.job_title,a.job_description,a.status,d.category_id,d.category_name,b.sub_category_id,b.sub_category_name,c.user_id,c.email_id,c.full_name,c.device_type,c.device_token  
		     from tb_private_jobs a 
		     INNER JOIN tb_category d ON a.category_id = d.category_id 
		     INNER JOIN tb_sub_category b ON a.sub_category_id = b.sub_category_id 
		     INNER JOIN tb_user c ON c.user_id = a.user_id 
		     WHERE a.private_job_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		       
		      $private_job_id = $row54['private_job_id'];
		      $job_title = $row54['job_title'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      $job_description = $row54['job_description'];
		      $category_name     = $row54['category_name'];
		      $sub_category_name = $row54['sub_category_name'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			$subject = "Private Post Approved Email"; 
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Approved Successfully.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$job_title.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>job description:</th><td> '.$job_description.' </td> 
                                        </tr> 
                                        <tr> 
                                            <th>sub category name:</th><td> '.$sub_category_name.' </td> 
                                        </tr> 
                                    </table> 
                                </body> 
                                </html>';  
    			   
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			  
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_private_jobs set status = 1,modified_time = now() where private_job_id = $postId";
		            
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
                        $body = $job_title.' has been Approved Successfully';
		                $params = [
                                'title'     => $category_name,
                                'body'      => $body,
                                'post_id' => $private_job_id,
                                'category_id' =>$category_id, 
                                'sub_category_id' =>$sub_category_id,
                                'type' => 3,
                                 'sound' =>'default',
                                'direction'=>'category'

                                 
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens)  ,                           //'badge'=>"1",
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        //   # print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
                        // --- Replace old FCM block with this ---
                            $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                            if (file_exists($serviceAccountFile)) {
                                $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                                $projectId = $serviceAccount['project_id'];
                        
                                // --- Create JWT ---
                                $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                                $now = time();
                                $claim = [
                                    'iss' => $serviceAccount['client_email'],
                                    'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                    'aud' => 'https://oauth2.googleapis.com/token',
                                    'iat' => $now,
                                    'exp' => $now + 3600
                                ];
                        
                                $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                                $base64UrlClaim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                                openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                                $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                                // --- Get Access Token ---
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
                        
                                if ($accessToken && $deviceTokens) {
                                    $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                    $notification = [
                                        'message' => [
                                            'token' => $deviceTokens,
                                            'notification' => [
                                                'title' => $category_name,
                                                'body'  => $body
                                            ],
                                            'data' => [
                                                'post_id' => $private_job_id,
                                                'category_id' => $category_id,
                                                'sub_category_id' => $sub_category_id,
                                                'type' => '3',
                                                'direction' => 'category'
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
                                    $result = curl_exec($ch);
                                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                    curl_close($ch);
                                }
                            } else {
                                error_log('Firebase key file not found at: ' . $serviceAccountFile);
                            }

		          
		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,type,category_id,sub_category_id,created_datetime) values('$user_id','$category_name','$body','$private_job_id','3','$category_id','$sub_category_id','$currentDateTime')";
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		public function rejectPrivatePost($postId,$con)
		{mysqli_set_charset($con, "utf8mb4");

		                $currentDateTime = date("Y-m-d H:i:s");

		     $sql54 = "select a.private_job_id,a.job_title,a.job_description,a.status,d.category_id,d.category_name,b.sub_category_id,b.sub_category_name,c.user_id,c.email_id,c.full_name,c.device_type,c.device_token  
		     from tb_private_jobs a 
		     INNER JOIN tb_category d ON a.category_id = d.category_id 
		     INNER JOIN tb_sub_category b ON a.sub_category_id = b.sub_category_id 
		     INNER JOIN tb_user c ON c.user_id = a.user_id 
		     WHERE a.private_job_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		       
		      $private_job_id = $row54['private_job_id'];
		      $job_title = $row54['job_title'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      $job_description = $row54['job_description'];
		      $category_name     = $row54['category_name'];
		      $sub_category_name = $row54['sub_category_name'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			$subject = "Private Post Reject Email"; 
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Rejected.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$job_title.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>job description:</th><td> '.$job_description.' </td> 
                                        </tr> 
                                        <tr> 
                                            <th>sub category name:</th><td> '.$sub_category_name.' </td> 
                                        </tr> 
                                    </table> 
                                </body> 
                                </html>';  
    			   
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			  
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_private_jobs set status = 2,modified_time = now() where private_job_id = $postId";
		            
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
                        $body = $job_title.' has been Rejected';
		                $params = [
                                'title'     => $category_name,
                                'body'      => $body,
                                'post_id' => $private_job_id,
                                'category_id' =>$category_id, 
                                'sub_category_id' =>$sub_category_id,
                                'type' => 3,
                                 'sound' =>'default',
                                 'direction'=>'category'

                                 
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens),
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        //   # print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
                        // --- Replace old FCM block with this ---
                            $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                            if (file_exists($serviceAccountFile)) {
                                $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                                $projectId = $serviceAccount['project_id'];
                        
                                // --- Create JWT ---
                                $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                                $now = time();
                                $claim = [
                                    'iss' => $serviceAccount['client_email'],
                                    'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                    'aud' => 'https://oauth2.googleapis.com/token',
                                    'iat' => $now,
                                    'exp' => $now + 3600
                                ];
                        
                                $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                                $base64UrlClaim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                                openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                                $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                                // --- Get Access Token ---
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
                        
                                if ($accessToken && $deviceTokens) {
                                    $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                    $notification = [
                                        'message' => [
                                            'token' => $deviceTokens,
                                            'notification' => [
                                                'title' => $category_name,
                                                'body'  => $body
                                            ],
                                            'data' => [
                                                'post_id' => $private_job_id,
                                                'category_id' => $category_id,
                                                'sub_category_id' => $sub_category_id,
                                                'type' => '3',
                                                'direction' => 'category'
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
                                    $result = curl_exec($ch);
                                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                    curl_close($ch);
                                }
                            } else {
                                error_log('Firebase key file not found at: ' . $serviceAccountFile);
                            }
		          
		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,type,category_id,sub_category_id,created_datetime) values('$user_id','$category_name','$body','$private_job_id','3','$category_id','$sub_category_id','$currentDateTime')";
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		// end Private post//
		
		// start Institute post//
		public function approveinstitutePost($postId,$con)
		{            $currentDateTime = date("Y-m-d H:i:s");
		mysqli_set_charset($con, "utf8mb4");

		     $sql54 = "select a.institute_id,a.institute_name,a.mobile,a.about_institute,a.courses_offered,a.institute_location,a.display_image,a.status,d.category_id,d.category_name,b.sub_category_id,b.sub_category_name,c.user_id,c.email_id,c.full_name,c.device_type,c.device_token  
		     from tb_institute a 
		     INNER JOIN tb_category d ON a.category_id = d.category_id 
		     INNER JOIN tb_sub_category b ON a.sub_category_id = b.sub_category_id 
		     INNER JOIN tb_user c ON c.user_id = a.user_id 
		     WHERE a.institute_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		      
		      $institute_id = $row54['institute_id'];
		      $institute_name = $row54['institute_name'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      $institute_name = $row54['institute_name'];
		      $category_name     = $row54['category_name'];
		      $sub_category_name = $row54['sub_category_name'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			$subject = "Institute Post Approved Email"; 
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Approved Successfully.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$institute_name.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>job description:</th><td> '.$institute_name.' </td> 
                                        </tr> 
                                        <tr> 
                                            <th>sub category name:</th><td> '.$sub_category_name.' </td> 
                                        </tr> 
                                    </table> 
                                </body> 
                                </html>';  
    			   
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			  
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_institute set status = 1,modified_time = now() where institute_id = $postId";
		            
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
                        $body = $institute_name.' has been Approved Successfully';
		                $params = [
                                'title'     => $category_name,
                                'body'      => $body,
                                'post_id' => $institute_id,
                                'category_id' =>$category_id, 
                                'sub_category_id' =>$sub_category_id,
                                'type' => 3,
                                 'sound' =>'default',
                                 'direction'=>'category'

                                 
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens),
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        //   # print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
		                // --- Replace old FCM block with this ---
                            $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                            if (file_exists($serviceAccountFile)) {
                                $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                                $projectId = $serviceAccount['project_id'];
                        
                                // --- Create JWT ---
                                $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                                $now = time();
                                $claim = [
                                    'iss' => $serviceAccount['client_email'],
                                    'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                    'aud' => 'https://oauth2.googleapis.com/token',
                                    'iat' => $now,
                                    'exp' => $now + 3600
                                ];
                        
                                $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                                $base64UrlClaim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                                openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                                $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                                // --- Get Access Token ---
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
                        
                                if ($accessToken && $deviceTokens) {
                                    $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                    $notification = [
                                        'message' => [
                                            'token' => $deviceTokens,
                                            'notification' => [
                                                'title' => $category_name,
                                                'body'  => $body
                                            ],
                                            'data' => [
                                                'post_id' => $institute_id,
                                                'category_id' => $category_id,
                                                'sub_category_id' => $sub_category_id,
                                                'type' => '3',
                                                'direction' => 'category'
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
                                    $result = curl_exec($ch);
                                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                    curl_close($ch);
                                }
                            } else {
                                error_log('Firebase key file not found at: ' . $serviceAccountFile);
                            }
		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,type,category_id,sub_category_id,created_datetime) values('$user_id','$category_name','$body','$institute_id','3','$category_id','$sub_category_id','$currentDateTime')";
                   
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		
		public function rejectInstitutePost($postId,$con)
		{
		                $currentDateTime = date("Y-m-d H:i:s");mysqli_set_charset($con, "utf8mb4");

		   $sql54 = "select a.institute_id,a.institute_name,a.mobile,a.about_institute,a.courses_offered,a.institute_location,a.display_image,a.status,d.category_id,d.category_name,b.sub_category_id,b.sub_category_name,c.user_id,c.email_id,c.full_name,c.device_type,c.device_token  
		     from tb_institute a 
		     INNER JOIN tb_category d ON a.category_id = d.category_id 
		     INNER JOIN tb_sub_category b ON a.sub_category_id = b.sub_category_id 
		     INNER JOIN tb_user c ON c.user_id = a.user_id 
		     WHERE a.institute_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		      //  print_r($row54);die;
		      
		      $institute_id = $row54['institute_id'];
		      $institute_name = $row54['institute_name'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      $institute_name = $row54['institute_name'];
		      $category_name     = $row54['category_name'];
		      $sub_category_name = $row54['sub_category_name'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			$subject = "Institute Post Reject Email"; 
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Rejected.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$institute_name.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>job description:</th><td> '.$institute_name.' </td> 
                                        </tr> 
                                        <tr> 
                                            <th>sub category name:</th><td> '.$sub_category_name.' </td> 
                                        </tr> 
                                    </table> 
                                </body> 
                                </html>';  
    			   
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			  
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_institute set status = 2,modified_time = now() where institute_id = $postId";
		            
		            $rowsAffected57 = mysqli_query($con,$sql57);
		          //  print_r($rowsAffected57);die;
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
                        $body = $institute_name.' has been Rejected';
		                $params = [
                                'title'     => $category_name,
                                'body'      => $body,
                                'post_id' => $institute_id,
                                'category_id' =>$category_id, 
                                'sub_category_id' =>$sub_category_id,
                                'type' => 3,
                                 'sound' =>'default',
                                 'direction'=>'category'

                                 
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens),
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        //   # print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
// 		          echo "User ID: $user_id <br>";
// echo "Full Name: $category_name <br>";
// echo "Body: $body <br>";
// echo "Institute ID: $institute_id <br>";
// echo "Category ID: $category_id <br>";
// echo "Subcategory ID: $sub_category_id <br>";
// echo "Current Date Time: $currentDateTime <br>";die;
                    // --- Replace old FCM block with this ---
                            $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                            if (file_exists($serviceAccountFile)) {
                                $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                                $projectId = $serviceAccount['project_id'];
                        
                                // --- Create JWT ---
                                $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                                $now = time();
                                $claim = [
                                    'iss' => $serviceAccount['client_email'],
                                    'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                    'aud' => 'https://oauth2.googleapis.com/token',
                                    'iat' => $now,
                                    'exp' => $now + 3600
                                ];
                        
                                $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                                $base64UrlClaim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                                openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                                $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                                // --- Get Access Token ---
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
                        
                                if ($accessToken && $deviceTokens) {
                                    $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                    $notification = [
                                        'message' => [
                                            'token' => $deviceTokens,
                                            'notification' => [
                                                'title' => $category_name,
                                                'body'  => $body
                                            ],
                                            'data' => [
                                                'post_id' => $institute_id,
                                                'category_id' => $category_id,
                                                'sub_category_id' => $sub_category_id,
                                                'type' => '3',
                                                'direction' => 'category'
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
                                    $result = curl_exec($ch);
                                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                    curl_close($ch);
                                }
                            } else {
                                error_log('Firebase key file not found at: ' . $serviceAccountFile);
                            }
		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,type,category_id,sub_category_id,created_datetime) values('$user_id','$category_name','$body','$institute_id','3','$category_id','$sub_category_id','$currentDateTime')";
                    $rowsAffected = mysqli_query($con,$sql);
                    // print_r($rowsAffected);die;
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		// end Institute post//
		
		public function getPostCount($CategoryId,$subCategoryId,$con)
		{
			
				if($CategoryId == '1')
    		         $sql = "select count(*) from tb_government_jobs where category_id = $CategoryId and sub_category_id= $subCategoryId";
    		    elseif($CategoryId == '2') 
    		        $sql = "select count(*) from tb_private_jobs where category_id = $CategoryId and sub_category_id= $subCategoryId";
                elseif($CategoryId == '3') 
    	        	$sql = "select count(*) from tb_institute where category_id = $CategoryId and sub_category_id= $subCategoryId";
    		    elseif($CategoryId == '4') 
    		        $sql = "select count(*) from tb_books_post where category_id = $CategoryId and sub_category_id= $subCategoryId";
                elseif($CategoryId == '5') 
    		 	    $sql = "select count(*) from tb_videos where category_id = $CategoryId and sub_category_id= $subCategoryId";
    		    elseif($CategoryId == '6') 
    			    $sql = "select count(*) from tb_current_affairs where category_id = $CategoryId and sub_category_id= $subCategoryId";
                elseif($CategoryId == '8') 
	        	    $sql = "select count(*) from tb_questionnaire where category_id = $CategoryId and sub_category_id= $subCategoryId";
           
           	$recordSet = mysqli_query($con,$sql);
			while($row = mysqli_fetch_array($recordSet))
			{
				$count = $row[0];
			}
			
			return $count;
			
			
		}
		public function getQualificationSubIdsCount($subCategoryId,$con)
		{
		  $sql = "select count(*) from tb_qualifications where sub_category_id= $subCategoryId";
		 $recordSet51 = mysqli_query($con,$sql);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		//checkIsExist
		public function checkIsExist($categoryId,$sub_category_name,$con)
		{
		  $sql = "select count(*) from tb_sub_category where category_id = '$categoryId' and sub_category_name= '$sub_category_name' ";
		 $recordSet51 = mysqli_query($con,$sql); //print_r($sql); die;
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		
		
		//Start Reported Posts//
		public function GovernmentReportedPosts($con)
		{mysqli_set_charset($con, "utf8mb4");
		    $sql = "select d.keyword,d.comment,a.govt_job_id,a.job_title,a.job_description, b.category_name,c.sub_category_name,a.status as job_status,a.created_datetime 
        		    from tb_reported_posts d 
        		    INNER JOIN tb_government_jobs a ON d.post_id = a.govt_job_id 
        		    INNER JOIN tb_category b ON a.category_id = b.category_id 
        		    INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id where d.category_id = '1' 
        		    ORDER BY d.created_datetime DESC";
            $recordSet42 = mysqli_query($con,$sql); #print_r($recordSet42); die;
			return $recordSet42;
		}
		
		public function PrivateReportedPosts($con)
		{mysqli_set_charset($con, "utf8mb4");
		    $sql = "select d.keyword,d.comment,a.private_job_id,a.job_title,a.job_description, b.category_name,c.sub_category_name,a.status as job_status,a.created_datetime 
        		    from tb_reported_posts d 
        		    INNER JOIN tb_private_jobs a ON d.post_id = a.private_job_id 
        		    INNER JOIN tb_category b ON a.category_id = b.category_id 
        		    INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id where d.category_id = '2' 
        		     ORDER BY d.created_datetime DESC";
            $recordSet42 = mysqli_query($con,$sql); #print_r($recordSet42); die;
			return $recordSet42;
		}	
		
		public function InstutionReportedPosts($con)
		{mysqli_set_charset($con, "utf8mb4");
		    $sql = "select d.keyword,d.comment,a.institute_id,a.institute_name,a.mobile,a.about_institute,a.institute_location,a.display_image,b.category_name,c.sub_category_name,a.status as job_status,a.created_datetime 
        		    from tb_reported_posts d 
        		    INNER JOIN tb_institute a ON d.post_id = a.institute_id 
        		    INNER JOIN tb_category b ON a.category_id = b.category_id 
        		    INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id where d.category_id = '3' 
        		     ORDER BY d.created_datetime DESC";
            $recordSet42 = mysqli_query($con,$sql); #print_r($recordSet42); die;
			return $recordSet42;
		}
		
		public function BooksReportedPosts($con)
		{mysqli_set_charset($con, "utf8mb4");
		    $sql = "select d.keyword,d.comment,a.book_id,a.book_title,a.book_price,a.description,a.language,a.publisher,a.edition,a.display_image,a.status as job_status,a.created_datetime 
        		    from tb_reported_posts d 
        		    INNER JOIN tb_books_post a ON d.post_id = a.book_id 
        		     where d.category_id = '4' 
        		     ORDER BY d.created_datetime DESC";
            $recordSet42 = mysqli_query($con,$sql); #print_r($recordSet42); die;
			return $recordSet42;
		}
		
		public function ResultsReportedPosts($con)
		{mysqli_set_charset($con, "utf8mb4");
		    $sql = "select d.keyword,d.comment,a.results_id,a.exam_name,a.results_url,a.status as job_status,d.created_datetime 
        		    from tb_reported_posts d 
        		    INNER JOIN tb_results a ON d.post_id = a.results_id 
        		     where 1=1
        		     ORDER BY d.created_datetime DESC";
            $recordSet42 = mysqli_query($con,$sql); #print_r($recordSet42); die;
			return $recordSet42;
		}
		public function VideoReportedPosts($con)
		{mysqli_set_charset($con, "utf8mb4");
		    $sql = "select d.keyword,d.comment,a.video_id,a.tutorial_name,a.source,a.youtube_url,a.description,a.status as job_status,d.created_datetime,b.category_name,c.sub_category_name
        		    from tb_reported_posts d 
        		    INNER JOIN tb_videos a ON d.post_id = a.video_id 
        		    INNER JOIN tb_category b ON a.category_id = b.category_id 
        		    INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id where d.category_id = '5' 
        		   
        		     ORDER BY d.created_datetime DESC ";
            $recordSet42 = mysqli_query($con,$sql); #print_r($recordSet42); die;
			return $recordSet42;
		}
		public function CurrentAffairsReportedPosts($con)
		{mysqli_set_charset($con, "utf8mb4");
		    $sql = "select d.keyword,d.comment,a.current_affairs_id,a.title,a.url,a.description,a.status as job_status,d.created_datetime,b.category_name,c.sub_category_name
        		    from tb_reported_posts d 
        		    INNER JOIN tb_current_affairs a ON d.post_id = a.current_affairs_id 
        		    INNER JOIN tb_category b ON a.category_id = b.category_id 
        		    INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id where d.category_id = '6' 
        		   
        		     ORDER BY d.created_datetime DESC ";
            $recordSet42 = mysqli_query($con,$sql); #print_r($recordSet42); die;
			return $recordSet42;
		}
		public function QuestionnaireReportedPosts($con)
		{mysqli_set_charset($con, "utf8mb4");
		    $sql = "select d.keyword,d.comment,a.questionnaire_id,a.title,a.url,a.description,a.status as job_status,d.created_datetime,b.category_name,c.sub_category_name
        		    from tb_reported_posts d 
        		    INNER JOIN tb_questionnaire a ON d.post_id = a.questionnaire_id 
        		    INNER JOIN tb_category b ON a.category_id = b.category_id 
        		    INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id where d.category_id = '8' 
        		   
        		     ORDER BY d.created_datetime DESC ";
            $recordSet42 = mysqli_query($con,$sql); #print_r($recordSet42); die;
			return $recordSet42;
		}
		
		public function instaReportedPosts($con)
		{mysqli_set_charset($con, "utf8mb4");
		    $sql = "select d.keyword,d.comment,a.instant_job_id,a.status as job_status,d.created_datetime,b.category_name,c.sub_category_name
        		    from tb_reported_posts d 
        		    INNER JOIN tb_instant_jobs a ON d.post_id = a.instant_job_id 
        		    INNER JOIN tb_category b ON a.category_id = b.category_id 
        		    INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id where d.category_id = '9' 
        		   
        		     ORDER BY d.created_datetime DESC ";
            $recordSet42 = mysqli_query($con,$sql); #print_r($recordSet42); die;
			return $recordSet42;
		}
		
		public function privacypolicy($con){
		    $sql = "select p.id, p.title,p.description from tb_privacy_policy p";
            $recordSetrr = mysqli_query($con,$sql); 
			return $recordSetrr;
		}
		public function terms($con){
		    $sql = "select p.terms_id, p.title,p.description from tb_terms_and_conditions p";
            $recordSetrr = mysqli_query($con,$sql); 
			return $recordSetrr;
		}
		public function about($con){
		    $sql = "select p.id, p.title,p.description from tb_about_us p";
            $recordSetrr = mysqli_query($con,$sql); 
			return $recordSetrr;
		}
		public function update_privacy_policy($id,$title,$description,$con){
		    $sql="Update tb_privacy_policy set title='".$title ."',description='".$description."' where  id='".$id."'";
		    $rowsAffected32 = mysqli_query($con,$sql);
			if($rowsAffected32 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		    
		    
		}
		public function update_terms_and_conditions($id,$title,$description,$con){
		    $sql="Update tb_terms_and_conditions set title='".$title ."',description='".$description."' where  terms_id='".$id."'";
		    $rowsAffected32 = mysqli_query($con,$sql);
			if($rowsAffected32 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		    
		    
		}
		public function update_about_us($id,$title,$description,$con){
		    $sql="Update tb_about_us set title='".$title ."',description='".$description."' where  id='".$id."'";
		    $rowsAffected32 = mysqli_query($con,$sql);
			if($rowsAffected32 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		    
		    
		}
		
		
		
		//End Reported Posts//
		public function getUserDetailsById($userId,$con)
		{
			$sql42 = "select a.user_id,a.full_name,a.email_id,a.country_code,a.phone_number,a.qualification_id,c.state,d.city_name,a.user_image,a.gender,DATE_FORMAT(a.dob, '%e %M %Y') AS dob
,a.status,a.created_datetime 
			from tb_user a 
			LEFT JOIN tb_state_list c ON a.state_id = c.state_id 
			LEFT JOIN tb_city_list d ON a.city_id = d.city_id where a.user_id = $userId";
			$recordSet42 = mysqli_query($con,$sql42);
			return $recordSet42;
		}
		
		public function getUserCountByStateId($stateId,$con)
		{
			$sql51 = "select count(*) from tb_user where state_id = $stateId";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getAllHighestQualifications($con)
		{
			$sql30 = "select * from highest_qualification order by highest_qualification ASC";
			$recordSet30 = mysqli_query($con,$sql30);
			return $recordSet30;
		}
		
		public function insertHighestQualification($highestQualification,$con)
		{
			$sql31 = "insert into highest_qualification(highest_qualification,created_time) values('".$highestQualification."',now())";
			
			$rowsAffected31 = mysqli_query($con,$sql31);
			if($rowsAffected31 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function updateHighestQualification($hqId,$highestQualification,$con)
		{
			$sql32 = "update highest_qualification set highest_qualification = '".$highestQualification."',modified_time = now() where hqid = $hqId";
			$rowsAffected32 = mysqli_query($con,$sql32);
			if($rowsAffected32 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function deleteHighestQualification($hqId,$con)
		{
			$sql33 = "delete from highest_qualification where hqid = $hqId";
			$rowsAffected33 = mysqli_query($con,$sql33);
			if($rowsAffected33 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function getAllRoles($con)
		{
			$sql34 = "select * from roles order by role_id ASC";
			$recordSet34 = mysqli_query($con,$sql34);
			return $recordSet34;
		}
		
		public function insertRole($role,$con)
		{
			$sql35 = "insert into roles(role,created_time) values('".$role."',now())";
			
			$rowsAffected35 = mysqli_query($con,$sql35);
			if($rowsAffected35 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function updateRole($roleId,$role,$con)
		{
			$sql36 = "update roles set role = '".$role."',modified_time = now() where role_id = $roleId";
			$rowsAffected36 = mysqli_query($con,$sql36);
			if($rowsAffected36 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function deleteRole($roleId,$con)
		{
			$sql37 = "delete from roles where role_id = $roleId";
			$rowsAffected37 = mysqli_query($con,$sql37);
			if($rowsAffected37 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function insertUniversity($countryId,$university,$con)
		{
			$sql38 = "insert into universities(country_id,university_name,created_time) values ($countryId,'".$university."',now())";
			$rowsAffected38 = mysqli_query($con,$sql38);
			if($rowsAffected38 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function updateUniversity($universityId,$countryId,$university,$con)
		{
			$sql39 = "update universities set country_id = $countryId,university_name = '".$university."',modified_time = now() where university_id = $universityId";
			$rowsAffected39 = mysqli_query($con,$sql39);
			if($rowsAffected39 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function deleteUniversity($universityId,$con)
		{
			$sql40 = "delete from universities where university_id = $universityId";
			$rowsAffected40 = mysqli_query($con,$sql40);
			if($rowsAffected40 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function getCompanyDetailsById($companyId,$con)
		{
			$sql41 = "select a.*,b.industry_name,c.country_name,d.state,e.city from company a INNER JOIN industry b ON a.industry_id = b.industry_id INNER JOIN countries c ON a.country_id = c.country_id INNER JOIN states d ON a.state_id = d.state_id INNER JOIN cities e ON a.city_id = e.city_id where a.company_id = $companyId";
			$recordSet41 = mysqli_query($con,$sql41);
			return $recordSet41;
		}
		
		public function getTalentDetailsById($talentId,$con)
		{
			$sql42 = "select a.talent_id,a.first_name,a.last_name,a.email,a.mobile_code,a.mobile,b.country_name,c.state,d.city,a.location,a.about_me,a.attachment,a.video,a.gender,a.dob,a.personal_website,a.twitter,a.linkedin,a.facebook,a.image,a.status from talent a LEFT JOIN countries b ON a.country_id = b.country_id LEFT JOIN states c ON a.state_id = c.state_id LEFT JOIN cities d ON a.city_id = d.city_id where a.talent_id = $talentId";
			$recordSet42 = mysqli_query($con,$sql42);
			return $recordSet42;
		}
		
		public function getTalentEducationalDetails($talentId,$con)
		{
			$sql43 = "select a.talent_id,a.hqid,b.highest_qualification,a.other_highest_qualification,c.country_name,d.university_name,a.professional_qualification,a.year_of_completion,a.mode_of_study from talent_educational_details a LEFT JOIN highest_qualification b ON a.hqid = b.hqid LEFT JOIN countries c ON a.country_id = c.country_id LEFT JOIN universities d ON a.university_id = d.university_id where a.talent_id = $talentId";
			$recordSet43 = mysqli_query($con,$sql43);
			return $recordSet43;
		}
		
		public function getTalentJobDetails($talentId,$con)
		{
			$sql44 = "select a.talent_id,a.work_experience,a.current_company,a.salary,a.working_period,a.location,b.industry_name,c.role,a.role_description from talent_job_details a LEFT JOIN industry b ON a.industry_id = b.industry_id LEFT JOIN roles c ON a.role_id = c.role_id where a.talent_id = $talentId";
			$recordSet44 = mysqli_query($con,$sql44);
			return $recordSet44;
		}
		
		public function getTalentJobPreferences($talentId,$con)
		{
			$sql45 = "select a.*,b.industry_name,c.role,GROUP_CONCAT(f.skill_name) as skill from talent_job_preferences a LEFT JOIN industry b ON a.industry_id = b.industry_id LEFT JOIN roles c ON a.role_id = c.role_id INNER JOIN talent_skills e ON a.talent_id = e.talent_id INNER JOIN skills f ON f.skill_id = e.skill_id where a.talent_id = $talentId";
			$recordSet45 = mysqli_query($con,$sql45);
			return $recordSet45;
		}
		
		public function getSubscriptionPlans($con)
		{
			$sql46 = "select * from company_subscription_plans ORDER BY plan_id ASC";
			$recordSet46 = mysqli_query($con,$sql46);
			return $recordSet46;
		}
		
		public function insertSubscriptionPlan($planName,$postLimit,$price,$con)
		{
			$sql47 = "insert into company_subscription_plans(membership_name,max_limit,currency_code,price) values('".$planName."','".$postLimit."','RM','".$price."')";
			$rowsAffected47 = mysqli_query($con,$sql47);
			if($rowsAffected47 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function updateSubscriptionPlan($planId,$planName,$postLimit,$price,$con)
		{
			$sql48 = "update company_subscription_plans set membership_name = '".$planName."',max_limit = '".$postLimit."',price = '".$price."' where plan_id = $planId";
			$rowsAffected48 = mysqli_query($con,$sql48);
			if($rowsAffected48 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function deleteSubscriptionPlan($planId,$con)
		{
			$sql49 = "delete from company_subscription_plans where plan_id = $planId";
			$rowsAffected49 = mysqli_query($con,$sql49);
			if($rowsAffected49 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		public function getCompaniesCount($con)
		{
			$sql50 = "select count(*) from company";
			$recordSet50 = mysqli_query($con,$sql50);
			while($row50 = mysqli_fetch_array($recordSet50))
			{
				$count50 = $row50[0];
			}
			
			return $count50;
		}
		
		public function getTalentCount($con)
		{
			$sql51 = "select count(*) from talent";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		
		public function getCompanySubscriptionsCount($con)
		{
			$sql52 = "select count(*) from company_subscription_details where payment_status = 1";
			$recordSet52 = mysqli_query($con,$sql52);
			while($row52 = mysqli_fetch_array($recordSet52))
			{
				$count52 = $row52[0];
			}
			
			return $count52;
		}
		
		public function getRevenueCount($con)
		{
			$sql53 = "select sum(a.price) from company_subscription_plans a INNER JOIN company_subscription_details b ON a.plan_id = b.plan_id where b.payment_status = 1";
			$recordSet53 = mysqli_query($con,$sql53);
			while($row53 = mysqli_fetch_array($recordSet53))
			{
				$count53 = $row53[0];
			}
			
			return $count53;
		}
		
		public function getRevenue($con)
		{
			$sql54 = "SELECT SUM(b.price) y, DATE_FORMAT(a.subscription_date, '%M %Y') label FROM company_subscription_details a INNER JOIN company_subscription_plans b ON a.plan_id = b.plan_id WHERE a.subscription_date >= NOW() - INTERVAL 1 YEAR AND a.payment_status = 1 GROUP BY MONTH(a.subscription_date) ORDER BY a.subscription_date asc";
			$recordSet54 = mysqli_query($con,$sql54);
			return $recordSet54;

		}
	
		
		public function getGigMilestones($postId,$con)
		{
		    $sql56 = "select * from company_gig_milestones where post_id = $postId ORDER BY milestone_id ASC";
		    $recordSet56 = mysqli_query($con,$sql56);
			return $recordSet56; 
		}
		
	
		
	
		public function latestAnnouncements($con)
		{
		    $sql59 = "select * from latest_announcement ORDER BY id desc";
		    $recordSet59 = mysqli_query($con,$sql59);
			return $recordSet59; 
		}
		public function getCourses($con)
		{
		    $sql60 = "select * from plans order by plan_id desc";
		    $recordSet60 = mysqli_query($con,$sql60);
			return $recordSet60; 
		}
		public function getCourseDetails($id,$con)
		{
		    $sql61 = "select * from plans where plan_id= $id";
		    $recordSet61 = mysqli_query($con,$sql61);
			return $recordSet61; 
		}
		public function getCourseFiles($id,$con)
		{
		    $sql62 = "select * from course_files where plan_id= $id";
		    $recordSet62 = mysqli_query($con,$sql62);
			return $recordSet62; 
		}
		public function deleteCourseFiles($planId,$con)
		{
			$sql63 = "update course_files set status=0,modified_time = now() where plan_id = $planId";
			$rowsAffected63 = mysqli_query($con,$sql63);
			if($rowsAffected63 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		public function deleteCourse($planId,$con)
		{
			$sql64 = "update plans set status=0 ,modified_time = now()where plan_id = $planId";
			$rowsAffected49 = mysqli_query($con,$sql64);
			if($rowsAffected64 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		///////////////
		public function getCategoriesCount($con)
		{
			$sql51 = "select count(*) from tb_category where status = 1";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getSubCategoriesCount($con)
		{
			$sql51 = "select count(*) from tb_sub_category where status=1";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getActiveUsersCount($con)
		{
			$sql51 = "select count(*) from tb_user ";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getDeActiveUsersCount($con)
		{
			$sql51 = "select count(*) from tb_user where status = 2";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getCoursesOfferedCount($con)
		{
			$sql51 = "select count(*) from tb_courses_offered where status = 1";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getQualificationsCount($con)
		{
			$sql51 = "select count(*) from tb_qualifications where status = 1";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getGovernmentPostsCount($con)
		{
		    $sql51 = "select count(*) from tb_government_jobs";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getPrivatePostsCount($con)
		{
		    $sql51 = "select count(*) from tb_private_jobs";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}	
		public function getInstitutesCount($con)
		{
		    $sql51 = "select count(*) from tb_institute
		    ";
		    
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getBooksCount($con)
		{
		    $sql51 = "select count(*) from tb_books_post";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getResultsPostCount($con)
        {
            $sql = "SELECT COUNT(*) FROM tb_results";
            $recordSet = mysqli_query($con, $sql);
            $count = 0;
            if ($recordSet) {
                $row = mysqli_fetch_array($recordSet);
                $count = $row[0];
            }
            return $count;
        }

		public function getVideoPostCount($con)
		{
		    $sql51 = "select count(*) from tb_videos ";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getCurrentAffairsCount($con)
		{
		    $sql51 = "select count(*) from tb_current_affairs ";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getQuestionnairesCount($con)
		{
		    $sql51 = "select count(*) from tb_questionnaire ";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		public function getInstantCount($con)
		{
		    $sql51 = "select count(*) from tb_instant_jobs ";
			$recordSet51 = mysqli_query($con,$sql51);
			while($row51 = mysqli_fetch_array($recordSet51))
			{
				$count51 = $row51[0];
			}
			
			return $count51;
		}
		//approverejectvideoPost  
		public function approverejectvideoPost($status,$postId,$con)
		{
		                $currentDateTime = date("Y-m-d H:i:s");mysqli_set_charset($con, "utf8mb4");

		     $sql54 = "select a.video_id,a.tutorial_name,a.source,a.youtube_url,a.description,c.category_id,s.sub_category_id,d.user_id,d.email_id,d.full_name,d.device_type,d.device_token,a.status,a.created_datetime
                        from tb_videos a 
                        LEFT JOIN tb_user d ON a.user_id = d.user_id 
                        INNER JOIN tb_category c ON a.category_id = c.category_id 
                        INNER JOIN tb_sub_category s ON a.sub_category_id = s.sub_category_id  WHERE a.video_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		        
		      $video_id = $row54['video_id'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      
		      
		      $title = $row54['tutorial_name'];
               
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			if($status == '1') { $subject = 'Video Tutorial Approved Email'; } else if($status == '2') { $subject = 'Video Tutorial Rejected Email'; } 
    		
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your Video Tutorial has been Approved Successfully.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Tutotial Name:</th><td> '.$title.' </td> 
                                        </tr> 
                                        <tr> 
                                            <th>Source:</th><td> '.$row54['source'].' </td> 
                                        </tr>
                                        <tr> 
                                            <th>Youtube URL:</th><td> '.$row54['youtube_url'].' </td> 
                                        </tr> 
                                    </table> 
                                </body> 
                                </html>';  
    			   #print_r($htmlContent); die;
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			 // print_r($htmlContent); die;
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_videos set status = $status,modified_time = now() where video_id = $postId";
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
		               if($status == '1') { $body = $title.' has been approved successfully'; } else if($status == '2') { $body = $title.' has been rejected'; } 
                        
		                $params = [
                                'title'     => "Videos",
                                'body'      => $body,
                                'post_id' => $video_id,
                                'type' => 3,
                                 'sound' =>'default',
                                 'direction'=>'category'

                                 
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens),
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                
                                //ios
                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        //   # print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
		          
		                // --- Replace old FCM block with this ---
                        $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                        
                        if (file_exists($serviceAccountFile)) {
                            $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                            $projectId = $serviceAccount['project_id'];
                        
                            // --- Create JWT ---
                            $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                            $now = time();
                            $claim = [
                                'iss' => $serviceAccount['client_email'],
                                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                'aud' => 'https://oauth2.googleapis.com/token',
                                'iat' => $now,
                                'exp' => $now + 3600
                            ];
                        
                            $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                            $base64UrlClaim  = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                            openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                            $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                            // --- Get Access Token ---
                            $ch = curl_init();
                            curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
                            curl_setopt($ch, CURLOPT_POST, true);
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                                'assertion'  => $jwt
                            ]));
                            $response = curl_exec($ch);
                            curl_close($ch);
                        
                            $tokenResponse = json_decode($response, true);
                            $accessToken   = $tokenResponse['access_token'] ?? '';
                        
                            if ($accessToken && $deviceTokens) {
                        
                                $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                // --- Notification payload ---
                                $notification = [
                                    'message' => [
                                        'token' => $deviceTokens,
                                        'notification' => [
                                            'title' => 'Videos',
                                            'body'  => $body
                                        ],
                                        'data' => [
                                            'post_id'        => $video_id,
                                            'category_id'    => $category_id,     // dynamic from DB
                                            'sub_category_id'=> $sub_category_id, // dynamic from DB
                                            'type'           => '3',              // your app’s video module type
                                            'direction'       => 'category'
                                        ]
                                    ]
                                ];
                        
                                // --- Send to Firebase ---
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
                                $result = curl_exec($ch);
                                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                curl_close($ch);
                        
                                // Optional debugging:
                                // error_log("FCM Response Code: $httpCode");
                                // error_log("FCM Response Body: $result");
                        
                            } else {
                                error_log('Firebase access token or device token missing');
                            }
                        } else {
                            error_log('Firebase key file not found at: ' . $serviceAccountFile);
                        }

		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,category_id,sub_category_id,type,created_datetime) values('$user_id','Videos','$body','$video_id','$category_id','$sub_category_id','3','$currentDateTime')";
                    #print_r($sql); die;
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		public function approverejectResultPost($status,$postId,$con)
		{            $currentDateTime = date("Y-m-d H:i:s");mysqli_set_charset($con, "utf8mb4");

		     $sql54 = "select a.results_id,a.exam_name,a.results_url,d.full_name,a.status,d.user_id,d.email_id,d.full_name,d.device_type,d.device_token
                        from tb_results a 
                        LEFT JOIN tb_user d ON a.user_id = d.user_id  WHERE a.results_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		        
		      $results_id = $row54['results_id'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      
		      
		      $exam_name = $row54['exam_name'];
		      $results_url     = $row54['results_url'];
		      
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			if($status == '1') { $subject = 'Result Post Approved Email'; } else if($status == '2') { $subject = 'Result Post Rejected Email'; } 
    		
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Approved Successfully.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$exam_name.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>URL:</th><td> '.$results_url.' </td> 
                                        </tr> 
                                        
                                    </table> 
                                </body> 
                                </html>';  
    			   
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			 // print_r($htmlContent); die;
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_results set status = $status,modified_time = now() where results_id = $postId";
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
                        if($status == '1') {$body = $exam_name.' has been approved successfully'; } else if($status == '2') { $body = $exam_name.' has been Rejected'; } 
		                $params = [
                                'title'     => "Results",
                                'body'      => $body,
                                'post_id' => $results_id,
                                
                                'type' => 3,
                                'sound' =>'default',
                                'direction'=>'category'

                                 
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens),
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        // //   print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
                        // --- Replace old FCM block with this ---
                        $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                        
                        if (file_exists($serviceAccountFile)) {
                            $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                            $projectId = $serviceAccount['project_id'];
                        
                            // --- Create JWT ---
                            $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                            $now = time();
                            $claim = [
                                'iss' => $serviceAccount['client_email'],
                                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                'aud' => 'https://oauth2.googleapis.com/token',
                                'iat' => $now,
                                'exp' => $now + 3600
                            ];
                        
                            $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                            $base64UrlClaim  = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                            openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                            $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                            // --- Get Access Token ---
                            $ch = curl_init();
                            curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
                            curl_setopt($ch, CURLOPT_POST, true);
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                                'assertion'  => $jwt
                            ]));
                            $response = curl_exec($ch);
                            curl_close($ch);
                        
                            $tokenResponse = json_decode($response, true);
                            $accessToken   = $tokenResponse['access_token'] ?? '';
                        
                            if ($accessToken && $deviceTokens) {
                        
                                $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                // --- Notification payload for Results ---
                                $notification = [
                                    'message' => [
                                        'token' => $deviceTokens,
                                        'notification' => [
                                            'title' => 'Results',
                                            'body'  => $body
                                        ],
                                        'data' => [
                                            'post_id'        => $results_id,
                                            'category_id'    => '6',   // Static main category for Results (if applicable)
                                            'sub_category_id'=> '0',   // Static or unused for Results
                                            'type'           => '3',   // Your app’s “results” module type
                                            'direction'       => 'category'
                                        ]
                                    ]
                                ];
                        
                                // --- Send to Firebase ---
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
                                $result = curl_exec($ch);
                                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                curl_close($ch);
                        
                                // Optional debug
                                // error_log("FCM Code: $httpCode");
                                // error_log("FCM Response: $result");
                        
                            } else {
                                error_log('Firebase access token or device token missing');
                            }
                        } else {
                            error_log('Firebase key file not found at: ' . $serviceAccountFile);
                        }

		          
		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,type,created_datetime) values('$user_id','Results','$body','$results_id','3','$currentDateTime')";
                   
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		//books 
		public function approveRejectBooksPost($status,$postId,$con)
		{            $currentDateTime = date("Y-m-d H:i:s");
mysqli_set_charset($con, "utf8mb4");
		     $sql54 = "select a.book_id,a.book_title,a.book_price,a.description,a.language,a.publisher,a.edition,a.display_image,d.full_name,a.status,d.user_id,d.email_id,d.full_name,d.device_type,d.device_token
                        from tb_books_post a 
                        LEFT JOIN tb_user d ON a.user_id = d.user_id  WHERE a.book_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		        
		      $book_id = $row54['book_id'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      //$category_name = $row54['category_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      
		      
		      $book_title = $row54['book_title'];
		      
		      $book_price     = $row54['book_price'];
		      $description=$row54['description'];
		      $language=$row54['language'];
		      $publisher=$row54['publisher'];
		      $edition=$row54['edition'];
		      $display_image=$row54['display_image'];
		      
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			if($status == '1') { $subject = 'Books Post Approved Email'; } else if($status == '2') { $subject = 'Books Post Rejected Email'; } 
    		
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Approved Successfully.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$book_title.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>Description:</th><td> '.$description.' </td> 
                                        </tr> 
                                        
                                    </table> 
                                </body> 
                                </html>';  
    			   
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			 // print_r($htmlContent); die;
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_books_post set status = $status,modified_time = now() where book_id = $postId";
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
                                if($status == '1') { $body = $book_title." has been approved successfully"; } else if($status == '2') { $body = $book_title.' has been Rejected'; } 
                                $params = [
                                'title'     => 'Books',
                                'body'      => $body,
                                'post_id' => $book_id,
                                
                                'type' => 3,
                                'sound' =>'default',
                                'direction'=>'category'

                                 
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                'registration_ids' => array($deviceTokens),
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        // //   print_r(json_encode($fields)); die;
                        //     curl_close($ch);//echo $result; die;
                        // --- Replace old FCM block with this ---
                            $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                            
                            if (file_exists($serviceAccountFile)) {
                                $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                                $projectId = $serviceAccount['project_id'];
                            
                                // --- Create JWT ---
                                $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                                $now = time();
                                $claim = [
                                    'iss' => $serviceAccount['client_email'],
                                    'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                    'aud' => 'https://oauth2.googleapis.com/token',
                                    'iat' => $now,
                                    'exp' => $now + 3600
                                ];
                            
                                $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                                $base64UrlClaim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                                openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                                $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                            
                                // --- Get Access Token ---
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
                            
                                if ($accessToken && $deviceTokens) {
                            
                                    $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                            
                                    // --- Notification title and data ---
                                    $notification = [
                                        'message' => [
                                            'token' => $deviceTokens,
                                            'notification' => [
                                                'title' => 'Books', // Static module name
                                                'body'  => $body
                                            ],
                                            'data' => [
                                                'post_id' => $book_id,
                                                'category_id' => '4', // Books main category id if applicable
                                                'sub_category_id' => '0',
                                                'type' => '3',
                                                'direction' => 'category'
                                            ]
                                        ]
                                    ];
                            
                                    // --- Send to Firebase ---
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
                                    $result = curl_exec($ch);
                                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                    curl_close($ch);
                            
                                    // --- Optional debug logs ---
                                    // error_log("FCM HTTP Code: $httpCode");
                                    // error_log("FCM Response: " . $result);
                                } else {
                                    error_log('Firebase access token or device token missing');
                                }
                            } else {
                                error_log('Firebase key file not found at: ' . $serviceAccountFile);
                            }

		          
		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,type,created_datetime,category_id,sub_category_id) values('$user_id','Books','$body','$book_id','3','$currentDateTime',4,0)";
                   
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		
		//Current affairs//
		public function approverejectCurrentAffairsPost($status,$postId,$con)
		{            $currentDateTime = date("Y-m-d H:i:s");mysqli_set_charset($con, "utf8mb4");

		     $sql54 = "select a.current_affairs_id,a.title,a.description,a.url,a.display_image,b.category_id,c.sub_category_id,d.user_id,d.email_id,d.full_name,d.device_type,d.device_token,a.status
                from tb_current_affairs a 
                INNER JOIN tb_category b ON a.category_id = b.category_id 
                INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
                LEFT JOIN tb_user d ON a.user_id = d.user_id  WHERE a.current_affairs_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		        
		      $current_affairs_id = $row54['current_affairs_id'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      
		      
		      $title = $row54['title'];
		      $description     = $row54['description'];
		      
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			if($status == '1') { $subject = 'Current affairs Post Approved Email'; } else if($status == '2') { $subject = 'Current affairs Post Rejected Email'; } 
    		
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Approved Successfully.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$title.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>Description:</th><td> '.$description.' </td> 
                                        </tr> 
                                        
                                    </table> 
                                </body> 
                                </html>';  
    			   
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			 // print_r($htmlContent); die;
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_current_affairs set status = $status,modified_time = now() where current_affairs_id = $postId";
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
	if($status == '1') { $body = $title.' has been approved successfully'; } else if($status == '2') { $body = $title.' has been Rejected'; } 		                $params = [
                                'title'     => "Current Affairs",
                                'body'      => $body,
                                'post_id' => $current_affairs_id,
                                
                                'type' => 3,
                                'sound' =>'default',
                                'direction'=>'category'

                                 
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens),
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        //   # print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
                        // --- Replace old FCM block with this ---
                        $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                        
                        if (file_exists($serviceAccountFile)) {
                            $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                            $projectId = $serviceAccount['project_id'];
                        
                            // --- Create JWT ---
                            $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                            $now = time();
                            $claim = [
                                'iss' => $serviceAccount['client_email'],
                                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                'aud' => 'https://oauth2.googleapis.com/token',
                                'iat' => $now,
                                'exp' => $now + 3600
                            ];
                        
                            $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                            $base64UrlClaim  = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                            openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                            $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                            // --- Get Access Token ---
                            $ch = curl_init();
                            curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
                            curl_setopt($ch, CURLOPT_POST, true);
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                                'assertion'  => $jwt
                            ]));
                            $response = curl_exec($ch);
                            curl_close($ch);
                        
                            $tokenResponse = json_decode($response, true);
                            $accessToken   = $tokenResponse['access_token'] ?? '';
                        
                            if ($accessToken && $deviceTokens) {
                        
                                $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                // --- Notification payload ---
                                $notification = [
                                    'message' => [
                                        'token' => $deviceTokens,
                                        'notification' => [
                                            'title' => 'Current Affairs',
                                            'body'  => $body
                                        ],
                                        'data' => [
                                            'post_id'        => $current_affairs_id,
                                            'category_id'    => $category_id,     // dynamic from DB
                                            'sub_category_id'=> $sub_category_id, // dynamic from DB
                                            'type'           => '3',              // your app’s video module type
                                            'direction'       => 'category'
                                        ]
                                    ]
                                ];
                        
                                // --- Send to Firebase ---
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
                                $result = curl_exec($ch);
                                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                curl_close($ch);
                        
                                // Optional debugging:
                                // error_log("FCM Response Code: $httpCode");
                                // error_log("FCM Response Body: $result");
                        
                            } else {
                                error_log('Firebase access token or device token missing');
                            }
                        } else {
                            error_log('Firebase key file not found at: ' . $serviceAccountFile);
                        }

		          
		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,category_id,sub_category_id,type,created_datetime) values('$user_id','Current Affairs','$body','$current_affairs_id','$category_id','$sub_category_id','3','$currentDateTime')";
                    #print_r($sql); die;
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		//Questionnaire
		public function approverejectQuestionnairesPost($status,$postId,$con)
		{            $currentDateTime = date("Y-m-d H:i:s");mysqli_set_charset($con, "utf8mb4");

		     $sql54 = "select a.questionnaire_id,a.description,a.display_image,a.title,b.category_id,c.sub_category_id,d.user_id,d.email_id,d.full_name,d.device_type,d.device_token,a.status
                        from tb_questionnaire a 
                        INNER JOIN tb_category b ON a.category_id = b.category_id 
                        INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
                        LEFT JOIN tb_user d ON a.user_id = d.user_id  WHERE a.questionnaire_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		        
		      $questionnaire_id = $row54['questionnaire_id'];
		      $title=$row54['title'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      
		      
		      
		      $description     = $row54['description'];
		      
		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			if($status == '1') { $subject = 'Questionnaire Post Approved Email'; } else if($status == '2') { $subject = 'Questionnaire Post Rejected Email'; } 
    		
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your post has been Approved Successfully.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$title.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>Description:</th><td> '.$description.' </td> 
                                        </tr> 
                                        
                                    </table> 
                                </body> 
                                </html>';  
    			   //print_r($htmlContent); die;
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			 // print_r($htmlContent); die;
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_questionnaire set status = $status,modified_time = now() where questionnaire_id = $postId";
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
	if($status == '1') { $body = $title.' has been approved successfully'; } else if($status == '2') { $body = $title.' has been Rejected'; } 		                $params = [
                                'title'     => "Questionnarie",
                                'body'      => $body,
                                'post_id' => $questionnaire_id,
                                
                                'type' => 3,
                                 'sound' =>'default',
                                 'direction'=>'category'

                                 
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens),
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                
                                //ios
                                                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        //   # print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
		                // --- Replace old FCM block with this ---
                    $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                    
                    if (file_exists($serviceAccountFile)) {
                        $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                        $projectId = $serviceAccount['project_id'];
                    
                        // --- Create JWT ---
                        $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                        $now = time();
                        $claim = [
                            'iss' => $serviceAccount['client_email'],
                            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                            'aud' => 'https://oauth2.googleapis.com/token',
                            'iat' => $now,
                            'exp' => $now + 3600
                        ];
                    
                        $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                        $base64UrlClaim  = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                        openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                        $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                    
                        // --- Get Access Token ---
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
                        curl_setopt($ch, CURLOPT_POST, true);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                            'assertion'  => $jwt
                        ]));
                        $response = curl_exec($ch);
                        curl_close($ch);
                    
                        $tokenResponse = json_decode($response, true);
                        $accessToken   = $tokenResponse['access_token'] ?? '';
                    
                        if ($accessToken && $deviceTokens) {
                    
                            $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                    
                            // --- Notification payload ---
                            $notification = [
                                'message' => [
                                    'token' => $deviceTokens,
                                    'notification' => [
                                        'title' => 'Videos',
                                        'body'  => $body
                                    ],
                                    'data' => [
                                        'post_id'        => $questionnaire_id,
                                        'category_id'    => $category_id,     // dynamic from DB
                                        'sub_category_id'=> $sub_category_id, // dynamic from DB
                                        'type'           => '3',              // your app’s video module type
                                        'direction'       => 'category'
                                    ]
                                ]
                            ];
                    
                            // --- Send to Firebase ---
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
                            $result = curl_exec($ch);
                            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                            curl_close($ch);
                    
                            // Optional debugging:
                            // error_log("FCM Response Code: $httpCode");
                            // error_log("FCM Response Body: $result");
                    
                        } else {
                            error_log('Firebase access token or device token missing');
                        }
                    } else {
                        error_log('Firebase key file not found at: ' . $serviceAccountFile);
                    }

		          
		           	$sql = "insert into tb_user_notifications(user_id,title,body,post_id,category_id,sub_category_id,type,created_datetime) values('$user_id','Questionnarie','$body','$questionnaire_id','$category_id','$sub_category_id','3','$currentDateTime')";
                #print_r($sql); die;
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		//Instant Posts
		public function approverejectInstantPost($status,$postId,$con)
		{            $currentDateTime = date("Y-m-d H:i:s");
mysqli_set_charset($con, "utf8mb4");
		     $sql54 = "select a.instant_job_id,a.display_image,b.category_id,c.sub_category_id,c.sub_category_name,d.user_id,d.email_id,d.full_name,d.device_type,d.device_token,a.status
                        from tb_instant_jobs a 
                        INNER JOIN tb_category b ON a.category_id = b.category_id 
                        INNER JOIN tb_sub_category c ON a.sub_category_id = c.sub_category_id 
                      LEFT JOIN tb_user d ON a.user_id = d.user_id  WHERE a.instant_job_id = $postId";
		        $recordSet54 = mysqli_query($con,$sql54); 
		        $row54=mysqli_fetch_array($recordSet54);
		        
		      $instant_job_id = $row54['instant_job_id'];
		      $category_id = $row54['category_id'];
		      $sub_category_id = $row54['sub_category_id'];
		      $user_id = $row54['user_id'];
		      $user_email = $row54['email_id'];
		      $full_name = $row54['full_name'];
		      $device_type = $row54['device_type'];
		      $deviceTokens = $row54['device_token'];
		      
		      
		      //$title = $row54['category_name'] .' '.$row54['sub_category_name'];
		      $title = $row54['sub_category_name'];

		    
		        $to = $user_email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			if($status == '1') { $subject = 'Insta Job Approved Email'; } else if($status == '2') { $subject = 'Insta Jobs Rejected Email'; } 
    		
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi , '.$full_name.'</h1>
                                   <p>Your Insta Job has been Approved Successfully.</p>
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Post Name:</th><td> '.$title.' </td> 
                                        </tr> 
                                        
                                        
                                    </table> 
                                </body> 
                                </html>';  
    			   //print_r($htmlContent); die;
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			 // print_r($htmlContent); die;
        			mail($to, $subject, $htmlContent, $headers);
        			
		            $sql57 = "update tb_instant_jobs set status = $status,modified_time = now() where instant_job_id = $postId";
		            $rowsAffected57 = mysqli_query($con,$sql57);
		           //--Start approve Job Post--//
		               // $api_access_key = SERVER_KEY;
if($status == '1') { $body = $title." has been approved successfully"; } else if($status == '2') { $body = $title.' has been Rejected'; } 		   
                        $params = [
                                'title'     => "Insta Jobs/Posts",
                                'body'      => $body,
                                'post_id' => $postId,
                                
                                'type' => 3,
                                 'sound' =>'default',
                                 'direction'=>'category'

                            
                                 //'badge'=>"1"
                                ]; 
                            
                            $fields = array(
                                    'registration_ids' => array($deviceTokens),
                                'priority' => 'high',
                            );
                            
                            if($device_type == 'Android')
                            {
                                //android
                                $fields['data'] = $params;
                                $fields['notification'] = $params;
                            }
                            else
                            {
                                //ios
                                                                                                $fields['data'] = $params;

                                $fields['notification'] = $params;
                            }
                      
                    
                        // $headers = array(
                        //     'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',
                        //     'Content-Type: application/json'
                        // );
                        // #Send Reponse To FireBase Server
                      
                        //     $ch = curl_init();
                        //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                        //     curl_setopt($ch, CURLOPT_POST, true);
                        //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                        //     $result = curl_exec($ch);
                        //   # print_r($result); die;
                        //     curl_close($ch);//echo $result; die;
                        
                        // --- Replace old FCM block with this ---
                        $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                        
                        if (file_exists($serviceAccountFile)) {
                            $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                            $projectId = $serviceAccount['project_id'];
                        
                            // --- Create JWT ---
                            $headerJwt = ['alg' => 'RS256', 'typ' => 'JWT'];
                            $now = time();
                            $claim = [
                                'iss' => $serviceAccount['client_email'],
                                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                                'aud' => 'https://oauth2.googleapis.com/token',
                                'iat' => $now,
                                'exp' => $now + 3600
                            ];
                        
                            $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($headerJwt)), '+/', '-_'), '=');
                            $base64UrlClaim  = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                            openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                            $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                        
                            // --- Get Access Token ---
                            $ch = curl_init();
                            curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
                            curl_setopt($ch, CURLOPT_POST, true);
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                                'assertion'  => $jwt
                            ]));
                            $response = curl_exec($ch);
                            curl_close($ch);
                        
                            $tokenResponse = json_decode($response, true);
                            $accessToken   = $tokenResponse['access_token'] ?? '';
                        
                            if ($accessToken && $deviceTokens) {
                        
                                $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                        
                                // --- Notification payload ---
                                $notification = [
                                    'message' => [
                                        'token' => $deviceTokens,
                                        'notification' => [
                                            'title' => 'Insta',
                                            'body'  => $body
                                        ],
                                        'data' => [
                                            'post_id'        => $instant_job_id,
                                            'category_id'    => $category_id,     // dynamic from DB
                                            'sub_category_id'=> $sub_category_id, // dynamic from DB
                                            'type'           => '3',              // your app’s video module type
                                            'direction'       => 'category'
                                        ]
                                    ]
                                ];
                        
                                // --- Send to Firebase ---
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
                                $result = curl_exec($ch);
                                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                                curl_close($ch);
                        
                                // Optional debugging:
                                // error_log("FCM Response Code: $httpCode");
                                // error_log("FCM Response Body: $result");
                        
                            } else {
                                error_log('Firebase access token or device token missing');
                            }
                        } else {
                            error_log('Firebase key file not found at: ' . $serviceAccountFile);
                        }
                                
                        		          
		          
$sql = "INSERT INTO tb_user_notifications (user_id, title, body, post_id, category_id, sub_category_id, type, created_datetime) VALUES ('$user_id', 'Insta Jobs/Posts', '$body', '$instant_job_id', '$category_id', '$sub_category_id', '3', '$currentDateTime')";
                        #print_r($sql); die;
                    $rowsAffected = mysqli_query($con,$sql);
        			if($rowsAffected > 0)
        			{
        			    
        				return true;
        			}
        			else
        			{
        				return false;
        			}
		}
		
		public function insertCategory($category_name, $final_file, $con) {
            
            $category_name = mysqli_real_escape_string($con, $category_name);
            $final_file = mysqli_real_escape_string($con, $final_file);
        
            // Construct the SQL query
            $sql = "INSERT INTO tb_category (category_name, category_image) VALUES ('$category_name', '$final_file')";
            
            // Print the SQL query
            echo "Last SQL query: $sql";
            
            // Execute the query
            $result = mysqli_query($con, $sql);
            
            // Check if insertion was successful
            if($result) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateCategory($categoryId, $category_name, $final_file, $con) {
            $category_name = mysqli_real_escape_string($con, $category_name);
            $categoryId = mysqli_real_escape_string($con, $categoryId);
            
            
            $sql = "UPDATE tb_category SET category_name='$category_name'";
        
    
            if ($final_file !== null) {
                $final_file = mysqli_real_escape_string($con, $final_file);
                $sql .= ", category_image='$final_file'";
            }
        
            // Add the WHERE clause to target the specific category by its ID
            $sql .= " WHERE category_id='$categoryId'";
        
            // Execute the SQL statement
            $result = mysqli_query($con, $sql);
        
            // Return true if the query is successful, false otherwise
            return $result ? true : false;
        }
        public function getAllBanners($con)
        {
            $sqlrithik = "select * from tb_banners order by banner_name ASC";
            $recordSetrithik = mysqli_query($con,$sqlrithik);
            return $recordSetrithik;
        }
        
        public function insertbanner($banner_name, $final_file, $con) {
          
            $banner_name = mysqli_real_escape_string($con, $banner_name);
            $final_file = mysqli_real_escape_string($con, $final_file);
        
            // Construct the SQL query
            $sql = "INSERT INTO tb_banners (banner_name, banner_image) VALUES ('$banner_name', '$final_file')";
            
            // Print the SQL query
            echo "Last SQL query: $sql";
            
            // Execute the query
            $result = mysqli_query($con, $sql);
            
            // Check if insertion was successful
            if($result) {
                return true;
            } else {
                return false;
            }
        }
	   public function updatebanner($bannerId, $banner_name, $final_file, $con) {
            $banner_name = mysqli_real_escape_string($con, $banner_name);
            $bannerId = mysqli_real_escape_string($con, $bannerId);
            
            
            $sql = "UPDATE tb_banners SET banner_name='$banner_name'";
        
    
            if ($final_file !== null) {
                $final_file = mysqli_real_escape_string($con, $final_file);
                $sql .= ", banner_image='$final_file'";
            }
        
            // Add the WHERE clause to target the specific category by its ID
            $sql .= " WHERE banner_id='$bannerId'";
        
            // Execute the SQL statement
            $result = mysqli_query($con, $sql);
        
            // Return true if the query is successful, false otherwise
            return $result ? true : false;
        }
        
             public function latest_users($con) {
                 mysqli_set_charset($con, "utf8mb4");
                $sql = "SELECT tb_user.full_name, tb_state_list.state, tb_user.phone_number,tb_user.device_type,CONCAT(
        DATE_FORMAT(tb_user.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT(tb_user.created_datetime,'%p'))
      ) as created_datetime
                        FROM tb_user 
                        LEFT JOIN tb_state_list ON tb_user.state_id = tb_state_list.state_id 
                        ORDER BY tb_user.created_datetime DESC 
                        LIMIT 10";
                $result = mysqli_query($con, $sql);
                $data = array();
                while ($row = mysqli_fetch_assoc($result)) {
                    $data[] = $row;
                }
                return json_encode($data);
            }
            
                 public function latest_posts($con) {
                     mysqli_set_charset($con, "utf8mb4");
                    // Define category post tables
                    $category_post_tables = array(
                        'Government Jobs' => 'tb_government_jobs',
                        'Private Jobs' => 'tb_private_jobs',
                        'Institutions' => 'tb_institute',
                        'Books' => 'tb_books_post',
                        'Videos' => 'tb_videos',
                        'Current affairs' => 'tb_current_affairs',
                        'Results' => 'tb_results',
                        'Questionnarie' => 'tb_questionnaire'
                    );
                
                    $category_post_fields = array(
                        'Government Jobs' => 'job_title',
                        'Private Jobs' => 'job_title',
                        'Institutions' => 'institute_name',
                        'Books' => 'book_title',
                        'Videos' => 'tutorial_name',
                        'Current affairs' => 'title',
                        'Results' => 'exam_name',
                        'Questionnarie' => 'title'
                    );
                
                    // Array to store posts
                    $posts = array();
                
                    // Fetch posts for each category and append to $posts array
                    foreach ($category_post_tables as $category_name => $table_name) {
                        $job_title = $category_post_fields[$category_name]; // Correct variable usage
                        $sql = "SELECT  '$category_name' as category_name, CONCAT(
        DATE_FORMAT($table_name.created_datetime,'%d %b %Y %h:%i'),
        ' ',
        UPPER(DATE_FORMAT($table_name.created_datetime,'%p'))
      ) as created_datetime, $table_name.$job_title as title, tb_user.full_name 
                                FROM $table_name 
                                JOIN tb_user ON tb_user.user_id = $table_name.user_id";
                        $result = mysqli_query($con, $sql);
                
                        // Fetch results and append to $posts array
                        while ($row = mysqli_fetch_assoc($result)) {
                            $posts[] = $row;
                        }
                    }
                
                    
                
                    // Sort the combined posts array by created_datetime in descending order
                    usort($posts, function($a, $b) {
                        return strtotime($b['created_datetime']) - strtotime($a['created_datetime']);
                    });
                
                    // Truncate the array to contain only the first 5 elements
                    $posts = array_slice($posts, 0, 10);
                
                    // Return the fetched posts
                    return json_encode($posts);
                }
                
                public function age_wise_users($con){
                    $sql="Select gender from tb_user";
                    $result=mysqli_query($con,$sql);
                    $posts=array();
                    while($row=mysqli_fetch_assoc($result)){
                        $posts[] = $row;
                    }
                    $Malecount=0;
                    $Femalecount =0;
                    $Othercount=0;
                    foreach($posts as $gender){
                        // print_r($gender['gender']);
                        if($gender['gender']=="Male"){
                            $Malecount+=1;
                        }
                        else if($gender['gender']=="Female"){
                            $Femalecount+=1;
                        }
                        else{
                            $Othercount+=1;
                            
                        }
                    }
                    $data['Malecount'] = $Malecount;
                    $data['Femalecount'] = $Femalecount;
                    $data['Othercount'] = $Othercount;
                    
                   return $data;
                    
                    
                }
public function age_gender_distribution($con) {
    // Execute the SQL query
    $query = "
        SELECT
            CASE
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 0 AND 18 THEN '0-18'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 19 AND 25 THEN '19-25'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 26 AND 35 THEN '26-35'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 36 AND 45 THEN '36-45'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) BETWEEN 46 AND 60 THEN '46-60'
                WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) > 60 THEN '60 and above'
                ELSE 'Invalid DOB'
            END AS age_category,
            gender,
            COUNT(*) AS user_count
        FROM
            tb_user
        WHERE
            dob != '0000-00-00'
        GROUP BY
            age_category,
            gender
    ";

    $result = mysqli_query($con, $query);

    // Initialize an array to store the chart data
    $chartData = array(
        'labels' => array('0-18', '19-25', '26-35', '36-45','46-60','60 and above', 'Invalid DOB'),
        'datasets' => array(
            array('label' => 'Male', 'backgroundColor' => '#64B5F6', 'data' => array_fill(0, 7, 0)),
            array('label' => 'Female', 'backgroundColor' => '#FF4081', 'data' => array_fill(0, 7, 0)),
            array('label' => 'Other', 'backgroundColor' => ' #757575', 'data' => array_fill(0, 7, 0))
        )
    );
//     $chartData = array(
//     'labels' => array('0-18', '19-25', '26-35', '36-45', '46-60', '60 and above', 'Invalid DOB'),
//     'datasets' => array(
//         array('label' => 'Male', 'backgroundColor' => array('#FFA726', '#66BB6A', '#AB47BC', '#FF7043', '#29B6F6', '#EF5350', '#9E9E9E'), 'data' => array_fill(0, 7, 0)),
//         array('label' => 'Female', 'backgroundColor' => array('#FFA726', '#66BB6A', '#AB47BC', '#FF7043', '#29B6F6', '#EF5350', '#9E9E9E'), 'data' => array_fill(0, 7, 0)),
//         array('label' => 'Other', 'backgroundColor' => array('#FFA726', '#66BB6A', '#AB47BC', '#FF7043', '#29B6F6', '#EF5350', '#9E9E9E'), 'data' => array_fill(0, 7, 0))
//     )
// );


    // Populate chart data dynamically
    while ($row = mysqli_fetch_assoc($result)) {
        $age_category_index = array_search($row['age_category'], $chartData['labels']);
        if ($age_category_index !== false) {
            switch ($row['gender']) {
                case 'Male':
                    $chartData['datasets'][0]['data'][$age_category_index] = $row['user_count'];
                    break;
                case 'Female':
                    $chartData['datasets'][1]['data'][$age_category_index] = $row['user_count'];
                    break;
                case 'Other':
                    $chartData['datasets'][2]['data'][$age_category_index] = $row['user_count'];
                    break;
            }
        }
    }

    // Return data as JSON
    return json_encode($chartData);
}








		
	}
?>