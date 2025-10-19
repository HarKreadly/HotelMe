<?php
// Connect To DATABASE:
function connectdb(){
    $host = 'localhost';
    $dbname = 'hotelme';
    $username = 'root'; 
    $password = '';
    $port=3306;
    $charset= 'UTF8'; 

    try { 
        $connect = new PDO("mysql:host=$host;dbname=$dbname;port=$port;charset=$charset", $username, $password);
        return $connect;
        
    }catch (PDOException $except){
        die("Error In Connecting to DataBase $dbname :" .$except->getMessage());

    }
}
?>