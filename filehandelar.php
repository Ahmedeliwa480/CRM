<?php
if(!file_exists('error.log')){
    die("file not exist");
}
// r+ => read
// w+ => write earse old data , create file if not exist 
// a+ => write and append at the end of file
$f = fopen('error.log','r+');
// $data = fread($f,filesize('error.log'));
// $data = file_get_contents('error.log');
// $data = fgets($f);
// echo $data ."<br>";
// $data = fgets($f);
// echo $data ."<br>";
// $data = fgets($f);
// echo $data;
// fwrite($f,"welcome file");
// unlink('error.log');
?>