<?php
	/*
	1)Version : 1.0
	
	2)File Created By : Mr.Akhil 
	
	3)File Created On : 10/08/2021
	
	4)File Modified By : 
	
	5)File Modified On : 
	*/	
	
	/*
	Functions
	(1.0)public function getConnection()--Returns ResourceId Or False
	(1.0)public function selectDatabase()--Returns True Or False
	*/	
	
	class dbConnection
	{//Class 'dbConnection' Opens Here
		
		//Declaring Variables
		private $server = "localhost";
		private $userName = "urcareerco_urcareer";
		private $password = "YeTKyZhI_pTF";
		private $database = "urcareerco_urcareer"; 
		
		
		
		//Defining Member Functions
		
		//(1.0)public function getConnection()--Returns ResourceId Or False
		public function getConnection()
		{//Function 'getConnection'	Opens Here
		
			$con = mysqli_connect($this->server,$this->userName,$this->password,$this ->database);
			return $con;
			
		}//Function 'getConnection'	Closes Here
		
		
				
	}//Class 'dbConnection' Closes Here
	
	date_default_timezone_set("Asia/Kolkata");

?>