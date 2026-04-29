<?php 


function getPDO() { 
    try{
        $db =  new PDO('mysql:host=localhost;dbname=webimmo;charset=utf8mb4', "root", "");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $db;
    }
    catch(PDOException $err){
        throw $err;

    }
    
}


function debugPDO(PDO $db){
    var_dump($db);
}
