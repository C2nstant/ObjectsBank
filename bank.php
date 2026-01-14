<?php
// Require for the classes
require 'classes/Account.php';
require 'classes/Customer.php';

// $accounts array with data
$accounts = [
    new Account('123456789', 'Checking', 2000.00),
    new Account('111111111', 'Savings', -250.00),
    new Account('222222222', 'Savings', 15000.00),
    new Account('789789789', 'Checking', -450.75),
];

// Create a Customer instance
$customer = new Customer('Places', 'Holderson', $accounts);

include 'includes/header.php';
?>

<h2>Name</h2> <h1><?php echo $customer->getCustomerFullName(); ?></h1><br>

<h2>Accounts</h2>

<table>
    <tr>
        <th>Account Number</th>
        <th>Type</th>
        <th>Balance</th>
    </tr>
    <?php foreach ($customer->getAccounts() as $account): ?>
    <tr>
        <td><?php echo $account->getAccountNumber(); ?></td>
        <td><?php echo $account->getType(); ?></td>
        <?php if ($account->getBalance() >= 0): ?>
            <td class="credit">₱<?php echo number_format($account->getBalance(), 2); ?></td>
        <?php else: ?>
            <td class="overdrawn">₱<?php echo number_format($account->getBalance(), 2); ?></td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>

<?php
// Include the footer.php
include 'includes/footer.php';
?>
