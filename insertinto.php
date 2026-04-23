<?php
$host = "127.0.0.1";
$dbuser = "root";
$dbpass = "";
$dbname = "is222";

$connect = mysqli_connect($host,$dbuser,$dbpass,$dbname,'3306');
if($connect){
echo "Connect Success <br>";
}else{
echo "Connect Failed";
}

$sql = "INSERT INTO internships
(studentID, firstName, lastName, email, term, company, address, province, startDate, endDate, contact)
VALUES
('6510101026', 'pitchapa', 'pitchapa', 'pitchapa@gmail.com', '1/2569', 'ABC Company', 'Bangkok 123', 'Bangkok', '2025-01-01', '2025-04-1', ' 0818440733')";

if ($connect->query($sql) === TRUE) {
echo "New record created successfully";
} else {
echo "Error: " . $sql . "<br>" . $connect->error;
}

$connect->close();
?>