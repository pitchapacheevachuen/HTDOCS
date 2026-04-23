<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>ลงทะเบียนกิจกรรม</title>
</head>

<body>

<h2>ระบบลงทะเบียนกิจกรรมมหาวิทยาลัย</h2>

<form method="POST">

ชื่อผู้สมัคร:
<input type="text" name="name" required>
<br><br>

ปีเกิด (พ.ศ.):
<input type="number" name="birthyear" required>
<br><br>

ประเภทกิจกรรม:
<select name="activity">
<option value="programming">Workshop Programming</option>
<option value="hackathon">Hackathon</option>
<option value="research">Research Conference</option>
</select>

<br><br>
<input type="submit" value="ลงทะเบียน">

</form>

<hr>

<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name=$_POST['name'];
$birthyear=$_POST['birthyear'];
$activity=$_POST['activity'];

$currentYear=2569;
$age=$currentYear-$birthyear;

if($activity=="programming"){
$minAge=15;
$activityName="Workshop Programming";
}
elseif($activity=="hackathon"){
$minAge=18;
$activityName="Hackathon";
}
else{
$minAge=20;
$activityName="Research Conference";
}

echo "ชื่อผู้สมัคร: ".$name."<br>";
echo "อายุ: ".$age." ปี<br>";
echo "กิจกรรม: ".$activityName."<br><br>";

if($age >= $minAge){
echo "สามารถเข้าร่วมกิจกรรมได้";
}
else{
echo "ไม่สามารถเข้าร่วมกิจกรรมได้ (อายุไม่ถึง)";
}

}

?>

</body>
</html>