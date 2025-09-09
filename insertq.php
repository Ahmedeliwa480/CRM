<?php
require_once "dbconection.php";
function addnewemp($fname,$lname,$depid,$jobid,$salary,$hdate){
    // connect with database
    $con = get_db_connection();
    //sql query
    $sql = "insert into employees (first_name,last_name,department_id,job_id,salary,hire_date)
            values (?,?,?,?,?,?)";
    //prepare sql
    $stmt = $con->prepare($sql);
    //send paramter to insert query
    $stmt->bind_param('ssiiis',$fname,$lname,$depid,$jobid,$salary,$hdate);
    if(!$stmt->execute()){
        return ["satuscode"=>500,"status"=>"error","message"=>"sql error".$stmt->error]; 
    }else{
    //get last added id
    $newempid = $stmt->insert_id;
    // $mess= "<h2 style='color:green'>".$fname." added success empid: ".$newempid."</h2>";
    return ["satuscode"=>201,"status"=>"success","message"=>$fname." added success empid: ".$newempid];
    }
}
?>