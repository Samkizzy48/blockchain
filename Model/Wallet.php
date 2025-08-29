<?php
include($_SERVER["DOCUMENT_ROOT"]."/Schema/databasecon.php");

class Wallet{
    private string $email;
    private string $firstName;
    private string $lastName;
    private string $walletAddress;
    private string $priv;
    private string $mnemonic;

    public function __construct($email, $firstName, $lastName, $walletAddress, $priv, $mnemonic){
        $this->email = $email;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->walletAddress = $walletAddress;
        $this->priv = $priv;
        $this->mnemonic = $mnemonic;
    }


    public function generateWallet(){
        global $dbconn;
        $prefix = '0x';
        $wad = md5($this->email.$this->firstName.$this->lastName);
        $wab = 0;
        $generatedWallet = substr($wad, 0, 42);
        $generatedWallet = $this->walletAddress;
        $privKey = $this->priv;
        $mnemonicc = $this->mnemonic;
        $emptyval ="";
        $q = $dbconn->prepare("INSERT INTO wallet(email, firstName, lastName, wallet_balance, wallet_address, mnemonic, privkey, xpub, derivationkey) VALUES(:email, :fn, :ln, :wb, :wad, :mn, :pk, :xpub, :dk)");
        $q->bindParam(':email', $this->email, PDO::PARAM_STR);
        $q->bindParam(':fn', $this->firstName, PDO::PARAM_STR);
        $q->bindParam(':ln', $this->lastName, PDO::PARAM_STR);
        $q->bindParam(':wb', $wab, PDO::PARAM_STR);
        $q->bindParam(':wad', $generatedWallet, PDO::PARAM_STR);
        $q->bindParam(':mn', $mnemonicc, PDO::PARAM_STR);
        $q->bindParam(':pk', $privKey, PDO::PARAM_STR);
        $q->bindParam(':xpub', $emptyval, PDO::PARAM_STR);
        $q->bindParam(':dk', $emptyval, PDO::PARAM_STR);
        $q->execute();
        if($q){
            return json_encode(array("status"=>"success", "response"=>array("walletAddress"=>$generatedWallet, "walletBalance"=>$wab, "seedphrase"=>$mnemonicc, "privateKey"=>$privKey)), true);
        }
        else{
            return json_encode(array("status"=>"failed", "response"=>"Oops!! something went wrong"), true);
        }
    }

    public function getWallet(){
        global $dbconn;
        $q = $dbconn->prepare("SELECT * FROM wallet WHERE email=:em");
        $q->bindParam(':em', $this->email, PDO::PARAM_STR);
        $q->execute();
        if($q->rowCount() > 0){
            $rq = $q->fetch(PDO::FETCH_ASSOC);
            $walletAddress = trim($rq["wallet_address"]);
            $walletBalance = trim($rq["wallet_balance"]);
            $mnemonic = trim($rq["mnemonic"]);
            $dataToSend = array(
                "walletAddress"=>$walletAddress,
                "walletBalance"=>$walletBalance,
                "seedphrase"=>$mnemonic,
                "privateKey"=>trim($rq["private_key"])
            );
            return json_encode(array("status"=>"success", "response"=>$dataToSend), true);
        }
        else{
            return json_encode(array("status"=>"failed", "response"=>"wallet not found"), true);
        }
    }
}
?>