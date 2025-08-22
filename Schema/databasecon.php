<?php
try{
    $hostserver ='mysql:host=localhost; dbname=samson';
    //$dbserver ='samson';
    $userserver ='samson';
    $pwdserver ='mysql';
    $dbconn = new PDO($hostserver, $userserver, $pwdserver);
    $dbconn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(Exception $e){
    echo "Connection failed".$e->getMessage();
}
?>