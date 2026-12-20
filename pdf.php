<?php

include "db.php";
require "vendor/autoload.php";

$result=$conn->query("select * from plant");

$pdf=new TCPDF();
$pdf->AddPage();
$pdf->setFont('times','I',12);
$pdf->Cell('0','10','plant','0','1','C');

$html='
<table border="1" cellpadding="5" style="background-color:blue"> <tr style="color:white">
            <td>Plant name</td>
            <td>Botanical Name</td>
            <td>Plant Category</td>
            <td>Selling price</td>
            <td>Availabale Quantity</td>
            <td>Sunlight Requirement</td>
            <td>Watering Frequency</td>
            <td>Supplier Email</td>
            <td>Added Date</td>
        </tr>

';

while($rows=$result->fetch_assoc()){
  $html .='
    <tr style="background-color:aqua">
        <td>'.$rows["plant_name"].'</td>
        <td>'.$rows["botanical_name"].'</td>
        <td>'.$rows["category"].'</td>
        <td>'.$rows["selling_price"].'</td>
        <td>'.$rows["available_quantity"].'</td>
        <td>'.$rows["sunlight_requirement"].'</td>
        <td>'.$rows["watering_frequency"].'</td>
        <td>'.$rows["supplier_email"].'</td>
        <td>'.$rows["added_date"].'</td>
    </tr>
';  
}

$html .='</table>';

$pdf->writeHtml($html,true,false,true,false,true,'C');
$pdf->Output('plant.pdf','D');

?>

csv
<?php
include "db.php";

header("Content-Type:text/csv");
header("content-disposition:attachment; filename=plant.csv");
$output=fopen("php://output","w");
fputcsv($output,array("plant_name","botanical_name","category","selling_price","available_quantity","sunlight_requirement","watering_frequency","supplier_email","added_date"));
$result=$conn->query("select * from plant");
while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
}
?>