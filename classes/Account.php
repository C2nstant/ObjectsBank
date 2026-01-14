<?php
class Account {
    // Initializing the variables
    private $accountNumber;
    private $type;
    private $balance;
    
    // constructor for the Account
    public function __construct($accountNumber, $type, $balance) {
        $this->accountNumber = $accountNumber;
        $this->type = $type;
        $this->balance = $balance;
    }
    
    // getter methods
    public function getAccountNumber() {
        return $this->accountNumber;
    }
    
    public function getType() {
        return $this->type;
    }
    
    public function getBalance() {
        return $this->balance;
    }
}
?>
