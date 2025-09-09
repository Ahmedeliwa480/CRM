<?php
require_once "dbconection.php";
function updateemp($empid,$fname,$lname,$depid,$jobid,$salary,$hdate){
    // connect with database
    $con = get_db_connection();
   
    //sql query
    $sql = "update employees set first_name = ?,last_name = ?,department_id = ?,job_id = ?,salary = ?,hire_date = ?
            where employee_id = ?";
    //prepare sql
    $stmt = $con->prepare($sql);
    //send paramter to query
    $stmt->bind_param('ssiiisi',$fname,$lname,$depid,$jobid,$salary,$hdate,$empid);
    if(!$stmt->execute()){
        die($stmt->error);
    }else{
    //get last added id
    // $newempid = $stmt->insert_id;
    if($stmt->affected_rows > 0){
        $mess= "<h2 style='color:green'>".$fname." updated success </h2>";
        header("location:index.php?mess=".$mess);
    }else{
        $mess= "<h2 style='color:red'>".$empid." not founded </h2>";
        header("location:index.php?mess=".$mess);
    }
    }
}
// }else{
//     header("location:index.php");
// }
?>
