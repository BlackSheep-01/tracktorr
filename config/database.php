
<?php

try{
    $pdo= new PDO("sqlite:" . __DIR__ . "/../project_manager.db"); //changed for hosting, hosting uses mysql db, this uses sqlite
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    die("Error: " . $e->getMessage());
}



