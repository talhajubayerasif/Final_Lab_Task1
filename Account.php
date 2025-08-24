<?php

class BankAccount{
	private $accountNumber;
	private $accountHolderName;
	private $blance;
	private $accountType;
	private $transactionHistory;
	private $initialBalance;

	public function __construct($accountNumber, $accountHolderName, $initialBalance, $accountType)
	{
		$this->accountNumber = $accountNumber;
        $this->accountHolderName = $accountHolderName;
        $this->balance = $initialBalance;
        $this->accountType = $accountType;
        $this->transactionHistory = [];

		echo "Account Created: {$this->accountNumber} - {$this->accountHolderName}";
		echo "<br>";
	}

	public function deposit($amount)
	{
		if($amount > 0){
			$this->balance += $amount;
			
		}else {
            $this->addTransaction("Deposit", $amount, false);
            echo "Deposit failed. Invalid amount.\n";
        }
		
	}
	public function withdraw($amount)
	{
		 if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            $this->addTransaction("Withdrawal", $amount, true);
            echo "Withdrawal of $" . number_format($amount, 2) . " successful. New balance: $" . number_format($this->balance, 2) . "\n";
        } else {
            $this->addTransaction("Withdrawal", $amount, false);
            echo "Withdrawal failed. Insufficient funds or invalid amount.";
        }
	}

	public function checkBlance()
	{
        echo "Current Balance: $" . number_format($this->balance, 2) . "\n";
        return $this->balance;
	}

	public function getAccountInfo()
	{

	}

	public function getTransactionHistory()
	{

	}
}
echo "== Personal Banking System ==";
$account1 = new BankAccount("ACC001","Talha", 150000, "Savings");

$account1->deposit(200.50);
$account1->deposit(150.00);

$widthdraw->amount(100)
?>