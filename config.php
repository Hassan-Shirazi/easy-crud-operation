<?php  
$connect = new mysqli("localhost" , "root" , "" , "simple_crud");

if(!$connect){
    echo "DataBase Error";
}
?>