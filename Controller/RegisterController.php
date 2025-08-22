<?php
if($_SERVER["REQUEST_METHOD"] ==="POST"){
    include($_SERVER["DOCUMENT_ROOT"]."/Model/Users.php");
    $firstName = htmlspecialchars($_POST["fname"]) ?? "";
    $lastName = htmlspecialchars($_POST["lname"]) ?? "";
    $email = htmlspecialchars($_POST["email"]) ?? "";
    $pwd = $_POST["pwd"];
    $cpwd = $_POST["cpwd"];

    if($firstName !=="" && $lastName !=="" && $email !=="" && $pwd !=="" && $cpwd !==""){
        if($pwd == $cpwd || $pwd === $cpwd){
            echo $newUser->registerUser($firstName, $lastName, $email, $pwd);
            return;
        }
        else{
            echo json_encode(array("status"=>"failed", "reason"=>"passwords do not match"), true);
        }
    }
    else{
        echo json_encode(array("status"=>"failed", "reason"=>"All fields must be filled"), true);
        return;
    }
}
else{
    echo json_encode(array("status"=>"failed", "reason"=>"request method should be a post"), true);
    return;
}
?>