<?php

$servername = "localhost";
$userame = "root";
$password = "";
$db_name = "GreeenLeaf";

$conn = new Mysqli($servername, $userame, $password, $db_name);

if(!$conn){
    echo "db not connected";
}
else{
    echo " "; 
}
?>























