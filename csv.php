<?php
include 'db.php';
header('content-type:text/csv');
header('content-disposition:attachment;filename=pro.csv');
$result=$conn->query('select * from pro');
$output=fopen('php://output','w');
fputcsv($output,array('ID','Name','Category','Price'));
while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
}

?>