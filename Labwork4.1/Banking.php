<?php
$balance = 0;
$accountNum = 0;
$accountName = "";
$branch = "";

function createAccount($accNum, $accName, $br)
{
    global $accountNum;
    global $accountName;
    global $branch;

    $accountNum = $accNum;
    $accountName = $accName;
    $branch = $br;
}
;

function depositeMoney($amount)
{
    global $balance;
    $balance += $amount;
}

function withrowMoney($amount)
{
    global $balance;
    $balance -= $amount;
}

function chekBalance()
{
    global $balance;
    echo "your blance is $balance <br>";
}

createAccount(23112007, "isha", "dindoli");
echo "$accountName <br>";
echo "$accountNum <br>";
echo "$branch<br>";
depositeMoney(10000);
withrowMoney(5000);
chekBalance();
depositeMoney(10000);
chekBalance();

?>