<?php

include("../database/connection.php");

if($conn){
    echo "Database Connected Successfully";
}
else{
    echo "Connection Failed";
}

?>