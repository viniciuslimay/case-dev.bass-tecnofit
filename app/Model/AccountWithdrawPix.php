<?php
namespace App\Model;

class AccountWithdrawPix extends Model
{
    protected ?string $table = 'account_withdraw_pix';
    protected string $primaryKey = 'account_withdraw_id';
    public bool $incrementing = false;
    protected string $keyType = 'string';

    protected array $fillable = [
        'account_withdraw_id',
        'type',
        'key',
    ];
}
