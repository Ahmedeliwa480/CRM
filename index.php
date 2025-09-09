<?php
require_once 'deleteq.php';
require_once 'insertq.php';
require_once 'updateq.php';
require_once 'selectq.php';
// crud 
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['search'])){
    $emp = getemp($_POST['empid']);
}
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['add'])){
    addnewemp($_POST['fname'],$_POST['lname'],$_POST['depid'],$_POST['jobid'],$_POST['salary'],$_POST['hdate']);
}
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['update'])){
     updateemp($_POST['empid'],$_POST['fname'],$_POST['lname'],$_POST['depid'],$_POST['jobid'],$_POST['salary'],$_POST['hdate']);
}
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['delete'])){
     deleteemp($_POST['empid']);
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>lab9</title>
        <link rel="stylesheet" href="css/mystyle.css" />
    </head>
    <body>
        <?php
    if(isset($_GET['mess'])){
        echo $_GET['mess'];
    }
    ?>
    <form action="index.php" method="POST">
        <input type="hidden" name="empid" value="<?php echo isset($emp['employee_id'])?$emp['employee_id']:''; ?>">
        <label>Emp First Name:</label><br>
        <input type="text" name="fname" value="<?php echo isset($emp['first_name'])?$emp['first_name']:''; ?>"><br>
         <label>Emp Last Name:</label><br>
        <input type="text" name="lname" value="<?php echo isset($emp['last_name'])?$emp['last_name']:''; ?>"><br>
        <label>Department:</label><br>
        <select name="depid">
            <option value="10" <?php echo isset($emp['department_id'])&&$emp['department_id']==10?'selected':''?>>HR</option>
            <option value="20" <?php echo isset($emp['department_id'])&&$emp['department_id']==20?'selected':''?>>IT</option>
            <option value="30" <?php echo isset($emp['department_id'])&&$emp['department_id']==30?'selected':''?> >Sales</option>
            <option value="40" <?php echo isset($emp['department_id'])&&$emp['department_id']==40?'selected':''?>>Finance</option>
        </select>
        <br>
        <label>Job:</label><br>
        <select name="jobid">
            <option value="1" <?php echo isset($emp['job_id'])&&$emp['job_id']==1?'selected':''?> >HR Specialist</option>
            <option value="2" <?php echo isset($emp['job_id'])&&$emp['job_id']==2?'selected':''?> >Software Engineer</option>
            <option value="3" <?php echo isset($emp['job_id'])&&$emp['job_id']==3?'selected':''?> >Sales Executive</option>
            <option value="4" <?php echo isset($emp['job_id'])&&$emp['job_id']==4?'selected':''?> >Accountant</option>
        </select>
        <br>
        <label>Salary:</label><br>
        <input type="number" name="salary" value="<?php echo isset($emp['salary'])?$emp['salary']:''; ?>"><br>
        <label>Hire date:</label><br>
        <input type="date" name="hdate" value="<?php echo isset($emp['hire_date'])?$emp['hire_date']:''; ?>"><br>
        <br>
        <button type="submit" name="add">ADD</button>
        <button type="submit" name="update">Update</button>
    </form>
    <form action="index.php" method="POST">
        <label>Emp ID:</label><br>
        <input type="text" name="empid"><br><br>
        <button type="submit" name="search">Search</button>
    </form>
    <form action="index.php" method="POST">
        <label>Emp ID:</label><br>
        <input type="text" name="empid"><br><br>
        <button type="submit" name="delete">Delete</button>
    </form>
        <table border="1px" width="60%" class="clear">
            <thead>
                <tr>
                    <th>Empid</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Job</th>
                    <th>Salary</th>
                    <th>Hire Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $employees = getallemp();
                if(!empty($employees)){
                    foreach ($employees as $emp){
                        echo "<tr>";
                            echo "<td>".$emp['employee_id']."</td>";
                            echo "<td>".$emp['first_name']." ".$emp['last_name']."</td>";
                            echo "<td>".$emp['department_id']."</td>";
                            echo "<td>".$emp['job_id']."</td>";
                            echo "<td>".$emp['salary']."</td>";
                            echo "<td>".$emp['hire_date']."</td>";
                        echo "</tr>";
                    }
                }else{
                    echo "<td colspan='6'>No data found</td>";
                }
                ?>

            </tbody>
        </table>
    </body>
</html>