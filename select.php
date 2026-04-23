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
echo "<br><br>";

$sql = "SELECT studentID, firstName, lastName, email, term, company, province FROM Internships";
$result = $connect->query($sql);

if ($result->num_rows > 0) {
while($row = $result->fetch_assoc()) {
echo "StudentID: " . $row["studentID"] .
" - Name: " . $row["firstName"] . " " . $row["lastName"] .
" - Email: " . $row["email"] .
" - Term: " . $row["term"] .
" - Company: " . $row["company"] .
" - Province: " . $row["province"] . "<br>";
}
} else {
echo "0 results";
}

$connect->close();
?>