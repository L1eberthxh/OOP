<?php

class BankAccount
{
    
    private string $owner;
    private float $balance;

    public function __construct(string $owner, float $initialBalance = 0)
    {
        $this->owner = $owner;
        $this->balance = $initialBalance;
    }

    public function deposit(float $amount): void
    {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }


    public function withdraw(float $amount): void
    {
        if ($amount > 0 && $this->balance >= $amount) {
            $this->balance -= $amount;
        }
    }

    public function getBalance(): float
    {
        return $this->balance;
    }
}

$account = new BankAccount("Рубикон", 1000);
$account->deposit(500);     
$account->withdraw(200);    

echo $account->getBalance(); 

?>