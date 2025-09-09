<?php
//database connection
require_once 'dbconection.php';

function getallemp(){
$con = get_db_connection();
// $empid = 1 ;
// write sql query
$sql = "select * from employees";
// prepare to excute query
$stmt = $con->prepare($sql);
// bind paramter 
// $stmt->bind_param('i',$empid);
// check if query faild
if(!$stmt->execute()){
    return ["satuscode"=>500,"status"=>"error","message"=>"sql error".$stmt->error];
}
//get all data from sql query 
$res = $stmt->get_result();
// if there are data return or not
if($res->num_rows>0){
    // convert to associative array multi value
    $data = $res->fetch_all(MYSQLI_ASSOC);
   return ["satuscode"=>200,"status"=>"success","message"=>"data retrive success","data"=>$data];
    //convert to associative array for single value
    // $data = $res->fetch_assoc();
    // echo "empid : ".$data['employee_id']."<br>";
    // echo "Emp name : ".$data['first_name']." ".$data['last_name']."<br>";
    // echo "Salary : ".$data['salary']."<br>";
    // echo "=================================<br>";  
    // if(!empty($data)){
        // foreach ($data as $row){
        //     echo "empid : ".$row['employee_id']."<br>";
        //     echo "Emp name : ".$row['first_name']." ".$row['last_name']."<br>";
        //     echo "Salary : ".$row['salary']."<br>";
        //     echo "=================================<br>";   
        // }
    // }else{
        //  echo "========== no data found ===========";
    // }
}else{
    return ["satuscode"=>400,"status"=>"error","message"=>"employees Not founded"];
}
// echo $data[1]["first_name"];
// echo "<pre>";
// var_dump($data);
// echo "</pre>";
$con->close();
}

function getemp($empid){
$con = get_db_connection();
// write sql query
$sql = "select * from employees where employee_id = ?";
// prepare to excute query
$stmt = $con->prepare($sql);
// bind paramter 
$stmt->bind_param('i',$empid);
// check if query faild
if(!$stmt->execute()){
    return ["satuscode"=>500,"status"=>"error","message"=>"sql error".$stmt->error];
}
//get all data from sql query 
$res = $stmt->get_result();
// if there are data return or not
if($res->num_rows>0){
    //convert to associative array for single value
    $data = $res->fetch_assoc();
    return ["satuscode"=>200,"status"=>"success","message"=>"data retrive success","data"=>$data];
}else{
    // $mess= "<h2 style='color:orange'> Empid: ".$empid." Not founded</h2>";
    return ["satuscode"=>400,"status"=>"error","message"=>"Empid: ".$empid." Not founded"];
}
$con->close();
}
?>