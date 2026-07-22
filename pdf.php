<?php
include 'db.php';
require 'Vendor/autoload.php';
$result=$conn->query('select * from pro');
$pdf=new TCPDF();
$pdf->AddPage();
$pdf->setFont('times','I',20);
$pdf->Cell(0,10,'Product Details',0,1,'C');

$html='<table styel="baackground-color:aqua" padding=10 border="1">
    <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price</th>
    </tr>
    ';


while($row=$result->fetch_assoc()){
$html.='<tr>
<td>'.$row['id'].'</td>
<td>'.$row['name'].'</td>
<td>'.$row['category'].'</td>
<td>'.$row['price'].'</td>
</tr>
';
}
$html.='</table>';
$pdf->writehtml($html,true,false,true,false,true);
$pdf->output('pro.pdf','D');

?>