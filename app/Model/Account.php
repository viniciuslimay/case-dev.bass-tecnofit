<?php
namespace App\Model;

use Hyperf\DbConnection\Model\Model;
use Hyperf\Database\Model\Concerns\HasUuids;

class Account extends Model
{
    use HasUuids;

    protected ?string $table = 'accounts';
    protected string $primaryKey = 'id';
    public bool $incrementing = false;
    protected string $keyType = 'string';

    protected array $fillable = [
        'id',
        'name',
        'balance',
    ];
}
