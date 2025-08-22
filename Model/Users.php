<?php
include($_SERVER["DOCUMENT_ROOT"]."/Schema/databasecon.php");
include($_SERVER["DOCUMENT_ROOT"]."/Model/Wallet.php");

class Users{
    function registerUser($firstname, $lastname, $email, $pwd){
        global $dbconn;
        try{
            //HASH THE PASSWORD
            $hpwd = md5($pwd);
            //CHECK IF EMAIL HAS BEEN REGISTERED
            $qc = $dbconn->prepare("SELECT email FROM users WHERE email=:em");
            $qc->bindParam(':em', $email, PDO::PARAM_STR);
            $qc->execute();
            if($qc->rowCount() < 1){
                //WRITE A QUERY THAT INSERT INTO DB
                $q = $dbconn->prepare("INSERT INTO users(
                    firstname, lastname, email, pwd) VALUES(:fn, :ln, :em, :pwd);
                ");
                $q->bindParam(':fn', $firstname, PDO::PARAM_STR);
                $q->bindParam(':ln', $lastname, PDO::PARAM_STR);
                $q->bindParam(':em', $email, PDO::PARAM_STR);
                $q->bindParam(':pwd', $hpwd, PDO::PARAM_STR);
                $q->execute();
                if($q){
                    return json_encode(array("status"=>"success", "reason"=>"Registration was successful"), true);
                }
                else{
                    return json_encode(array("status"=>"failed", "reason"=>"failed to insert into database"), true);
                }
            }
            else{
                return json_encode(array("status"=>"failed", "reason"=>"Email already exist"), true);
            }
        }
        catch(Exception $e){
            return json_encode(array("status"=>"failed", "reason"=>$e->getMessage()), true);
        }
    }




    function loginUser($email, $pwd){
        global $dbconn;
        try {
            $hpwd = md5($pwd);
            $q = $dbconn->prepare("SELECT * FROM users WHERE email=:em AND pwd=:pwd");
            $q->bindParam(':em', $email, PDO::PARAM_STR);
            $q->bindParam(':pwd', $hpwd, PDO::PARAM_STR);
            $q->execute();
            if($q->rowCount() > 0){
                $rq = $q->fetch(PDO::FETCH_ASSOC);

                //fetch wallet details too
                $wad ="";
                $wall ="";
                $sp = "";
                $nwall = new Wallet($email, $rq["firstname"], $rq["lastname"], "", "", "");
                $walletDetails = json_decode($nwall->getWallet(), true);
                if($walletDetails["status"] ==="success"){
                    $walletAddr = $walletDetails["response"]["walletAddress"];
                    $walletBal = $walletDetails["response"]["walletBalance"];
                    $sphh = $walletDetails["response"]["seedphrase"];
                    $wad = $walletAddr;
                    $wall = $walletBal;
                    $sp = $sphh;
                }


                $arrt = array(
                    "userId"=>trim($rq["users_id"]),
                    "firstName"=> trim($rq["firstname"]),
                    "lastName"=>trim($rq["lastname"]),
                    "email"=>trim($rq["email"]),
                    "walletAddress"=>$wad,
                    "walletBalance"=>$wall,
                    "seedphrase"=>$sp
                );
                return json_encode(array("status"=>"success", "data"=>$arrt), true);   
            }
            else{
                return json_encode(array("status"=>"failed", "reason"=>"user not registered"), true);
            }
        }
        catch (Exception $e) {
            return json_encode(array("status"=>"failed", "reason"=>$e->getMessage()), true);
        }
    }
}


$newUser = new Users();
?>