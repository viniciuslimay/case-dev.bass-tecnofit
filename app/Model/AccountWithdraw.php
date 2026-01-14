<?php
namespace App\Model;

class AccountWithdraw extends Model
{
    protected ?string $table = 'account_withdraw';
    protected string $primaryKey = 'id';
    public bool $incrementing = false;
    protected string $keyType = 'string';

    protected array $fillable = [
        'id',
        'account_id',
        'amount',
        'status',
        'method',
        'scheduled_at',
        'processed_at',
        'failure_reason',
    ];

    protected array $casts = [
        'scheduled' => 'bool',
        'done' => 'bool',
        'error' => 'bool',
        'scheduled_for' => 'datetime',
    ];

    public function pix()
    {
        return $this->hasOne(AccountWithdrawPix::class, 'account_withdraw_id');
    }
}
