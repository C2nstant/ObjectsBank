<?php
class Customer {
    // Initializing the variables
    private $firstName;
    private $lastName;
    private $accounts;
    
    // constructor for the Customer
    public function __construct($firstName, $lastName, $accounts = []) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->accounts = $accounts;
    }
    
    //getter methods
    public function getCustomerFullName() {
        return $this->firstName . ' ' . $this->lastName;
    }
    
    public function getAccounts() {
        return $this->accounts;
    }
}
?>
