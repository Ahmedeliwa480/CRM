<?php
function get_db_connection(){
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $dbname= "hr";
    $con = new mysqli($hostname,$username,$password,$dbname);
    if($con->connect_error){
        die($con->connect_error);
        // exit;
    }
    $con->set_charset('utf8');
    return $con;
}

?>