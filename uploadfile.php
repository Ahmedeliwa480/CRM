<?php

if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['up'])){
    echo "<pre>";
    var_dump($_FILES['myfile']);
    echo "</pre>";
    // $filename=$_FILES['myfile']['name'];
    // $filetype=$_FILES['myfile']['type'];
    // $filetmpname=$_FILES['myfile']['tmp_name'];
    // $fileerror=$_FILES['myfile']['error'];
    // $filesize=$_FILES['myfile']['size'];
    // if($fileerror==0){
    //     $filesizemb = $filesize / (1024*1024);
    //     if($filesizemb > 2){
    //         echo "available size must be 2MB";
    //     }else{
    //         $arr = explode('.',$filename);
    //         $ext=strtolower(end($arr));
    //         $avext = ["jpg","png","gif"];
    //         if(in_array($ext,$avext)){
    //             if(move_uploaded_file($filetmpname,'images/'.$filename)){
    //                 echo "file uploaded successs";
    //             }else{
    //                 echo "fail: please try agian";
    //             }
    //         }else{
    //             echo "extention not available : jpg , png , gif";
    //         }
    //     }
    // }else{
    //     echo "you should select file to upload";
    // }

}

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>upload file</title>
    </head>
    <body>
        <br>
        <form action="uploadfile.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="myfile[]" multiple> <br><br>
            <button type="submit" name="up">upload</button>
        </form>
    </body>
</html>