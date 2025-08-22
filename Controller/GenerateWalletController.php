<?php
include($_SERVER["DOCUMENT_ROOT"]."/Model/Wallet.php");
if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] ==="POST"){
    $email = htmlspecialchars($_POST["email"]) ?? "";
    $firstName = htmlspecialchars($_POST["firstName"]) ?? "";
    $lastName = htmlspecialchars($_POST["lastName"]) ?? "";
    $walletAddr = htmlspecialchars($_POST["walletAddress"]) ?? "";
    $privKey = htmlspecialchars($_POST["privKey"]) ?? "";
    $mnemonic = htmlspecialchars($_POST["mnemonic"]) ?? "";

    $newWallet = new Wallet($email, $firstName, $lastName, $walletAddr, $privKey, $mnemonic);
    echo $newWallet->generateWallet();
    exit;
}
?>