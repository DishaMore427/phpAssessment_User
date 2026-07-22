<?php
$servername="localhost";
$username="root";
$password="";
$dbname="j22php";
$conn=new mysqli($servername,$username,$password,$dbname);
if (! $conn) {
    # code...
    echo "DB not Connected";
}
?>