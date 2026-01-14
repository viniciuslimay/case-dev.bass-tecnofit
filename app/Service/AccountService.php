<?php
namespace App\Service;

use App\Model\Account;
use Hyperf\DbConnection\Db;
use Hyperf\Stringable\Str;

class AccountService
{
    public function create(string $name, float $balance = 0.00): Account
    {
        return Db::transaction(function () use ($name, $balance) {
            return Account::create([
                'id' => (string) Str::uuid(),
                'name' => $name,
                'balance' => $balance,
            ]);
        });
    }
}