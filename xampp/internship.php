<?php
$host = "127.0.0.1";
$dbuser = "root";
$dbpass = "";
$dbname = "is222";

$connect = mysqli_connect($host,$dbuser,$dbpass,$dbname,'3306');
if($connect){
	echo "Connect Success";
}else{
	echo "Connect Failed";
}

$sql = "INSERT INTO t_student (stdID,firstname,lastname,email,term,company,address,province,startdate,enddate,contact)
VALUES ('6510101026', 'pitchapa', 'cheevachuen', 'pitchapa@gmail.com', 'two', 'swu', 'ladprao', '06-01-26', '06-05-26', 'mom')";

if ($connect->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $connect->error;
}

$connect->close();
?>