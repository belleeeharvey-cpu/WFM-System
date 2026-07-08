<?php

require_once "config/database.php";

$db = new Database();

$conn = $db->connect();

if($conn){

    echo "<h2 style='color:green;'>Database Connected Successfully</h2>";

}else{

    echo "Failed";

}