<?php
include($_SERVER["DOCUMENT_ROOT"]."/Model/Users.php");
if($_SERVER["REQUEST_METHOD"] ==="POST"){
    $email = htmlspecialchars($_POST["email"]) ?? "";
    $pwd = $_POST["pwd"] ?? "";

    if($email !=="" && $pwd !==""){
        echo $newUser->loginUser($email, $pwd);
        return;
    }
    else{
        echo json_encode(array("status"=>"failed", "reason"=>"please enter Email and Password"), true);
        return;
    }
}
else{
    echo json_encode(array("status"=>"failed", "reason"=>"only POST request allowed"), true);
    return;
}
?>