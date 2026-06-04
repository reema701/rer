<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "college";

$conn = new mysqli($servername, $username, $password, $dbname, 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Students Table</h2>";

$sql_students = "SELECT student_id, studentname AS sname, teachername AS tname FROM student";
$result_students = $conn->query($sql_students);

if ($result_students && $result_students->num_rows > 0) {
    while ($row = $result_students->fetch_assoc()) {
        echo "ID: " . $row["student_id"] . "<br>";
        echo "Student Name: " . $row["sname"] . "<br>";
        echo "Teacher Name: " . $row["tname"] . "<br><br>";
    }
} else {
    echo "No students found<br>";
}

echo "<h2>Teachers Table</h2>";

$sql_teachers = "SELECT teacher_id, teachername AS tname, coursename FROM teacher";
$result_teachers = $conn->query($sql_teachers);

if ($result_teachers && $result_teachers->num_rows > 0) {
    while ($row = $result_teachers->fetch_assoc()) {
        echo "ID: " . $row["teacher_id"] . "<br>";
        echo "Teacher Name: " . $row["tname"] . "<br>";
        echo "Course Name: " . $row["coursename"] . "<br><br>";
    }
} else {
    echo "No teachers found";
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ITC</title>
  <img src="file:///C:/xampp/htdocs/logo.png">
    <link rel="stylesheet" type="text/css" href="mystyle.css">

</head>

<body>

 <style>
   body{
  margin:0;
  min-height:100vh;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  font-family:Arial, sans-serif;
  color:#fff;

    background-color: #ffffff;
    }
.card{
  width: min(700px, 90%); 
  padding: 40px 36px;      
  border: 1px solid rgba(0, 0, 0, 0.5);
  border-radius: 16px;
  background: linear-gradient(135deg, #000033, #000066);
  box-shadow: 0 18px 50px rgba(0,0,0,0.6);
  text-align: center;
  color: #fff;
}
   .top-row {
  display: flex;
  gap: 15px; 
}
    a{ color:#fff; text-decoration:none; font-size:14px; }
    a:hover{ text-decoration:underline; }
    img{
      width:260px;
      height:auto;
      display:block;
      margin:6px auto 10px;
    }
    label{
      display:block;
      margin-top:10px;
      font-size:14px;
      text-align:left;
    }
    input{
      width:100%;
      padding:10px 12px;
      margin-top:6px;
      border-radius:10px;
      border:1px solid rgba(255,255,255,0.25);
      outline:none;
    }
    input[type="submit"]{
      width:100%;
      padding:10px 12px;
      margin-top:14px;
      border-radius:10px;
      border:none;
      background:#2314ff;
      color:#fff;
      cursor:pointer;
      font-size:15px;
    }
	footer {
  background-color:#000000;
  padding:5px;       
  font-size:12px;     
  text-align:center;
  width:100%;
  position:fixed;
  bottom:0;
}
    input[type="submit"]:hover{
      background:#1a10c7;
    }
    footer{
      margin-top:14px;
      font-size:13px;
      opacity:0.9;
    }
	.dropbtn {
  background-color: #04AA6D;
  color: white;
  padding: 16px;
  font-size: 16px;
  border: none;
}
.dropdown {
  position: relative;
  display: inline-block;
}
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}
.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}
.dropdown-content a:hover {background-color: #ddd;}

.dropdown:hover .dropdown-content {display: block;}

.dropdown:hover .dropbtn {background-color: #3e8e41;}
h1 { background-color: ;
 color: black;
}

  </style>
  <div class="card">
    <div class="top-row">
	
    </div>


  <h2>Information for students and teachers</h2>

<div class="dropdown">
  <button class="dropbtn">Dropdown</button>
  <div class="dropdown-content">
    <a href="#">Teacher information</a>
    <a href="#"> Student information</a>
   
  </div>
</div>

    <form action="file:///C:/Users/Reema/Documents/Home.html" method="get">
   
 <input type="submit" value="Logout">
    </form>
  </div>

  <footer>
  <h4>Follow us on</h4>
        <div>  <a href="https://www.tiktok.com/@itfckhobar">  TikTok
</a>
	   
	        <a href="https://www.linkedin.com/company/international-technical-female-college-alkhobar"> - Linkedin </a></footer>

</body>
</html>