<?php
require_once "dbconection.php";
function deleteemp($empid){
    // connect with database
    $con = get_db_connection();
   
    //sql query
    $sql = "delete from employees where employee_id = ?";
    //prepare sql
    $stmt = $con->prepare($sql);
    //send paramter to query
    $stmt->bind_param('i',$empid);
    if(!$stmt->execute()){
        die($stmt->error);
    }else{
    //get last added id
    // $newempid = $stmt->insert_id;
    if($stmt->affected_rows > 0){
        $mess= "<h2 style='color:green'>".$empid." deleteted success </h2>";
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
