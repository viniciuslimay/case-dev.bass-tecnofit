<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Account;
use App\Model\AccountWithdraw;
use App\Model\AccountWithdrawPix;
use App\Exception\CaseException;
use App\Pix\PixKeyValidatorFactory; 
use Carbon\Carbon;
use Hyperf\DbConnection\Db;
use Hyperf\Stringable\Str;
use Hyperf\AsyncQueue\Driver\DriverFactory;
use Hyperf\Context\ApplicationContext;
use App\Job\SendWithdrawEmailJob;

class WithdrawService
{

    public function execute(string $accountId, array $payload): array   
    {
        $validator = PixKeyValidatorFactory::make($payload['pix']['type']);
        $validator->validate($payload['pix']['key']);

        return Db::transaction(function () use ($accountId, $payload) {
            $account = Account::query()->where('id', $accountId)->lockForUpdate()->first();

            if (!$account) {
                throw new CaseException('Conta não encontrada.', 404);
            }

            $amount = (float) ($payload['amount'] ?? 0);

            if ($amount <= 0) {
                throw new CaseException('Valor inválido.', 404);
            }

            $scheduledFor = null;
            $isScheduled = false;

            if (!empty($payload['schedule'])) {
                $scheduledFor = Carbon::parse($payload['schedule']);

                if ($scheduledFor->isPast()) {
                    throw new CaseException('Não é possível agendar saque para o passado.', 404);
                }

                $isScheduled = true;
            }

            if (! $isScheduled && $account->balance < $amount) {
                throw new CaseException('Saldo insuficiente. Atualmente você possui: R$' . $account->balance, 404);
            }

            $withdrawId = (string) Str::uuid();

            $withdraw = AccountWithdraw::create([
                'id' => $withdrawId,
                'account_id' => $account->id,
                'method' => 'PIX',
                'amount' => $amount,
                'scheduled' => $isScheduled,
                'scheduled_for' => $scheduledFor,
                'done' => ! $isScheduled,
                'error' => false,
            ]);

            AccountWithdrawPix::create([
                'account_withdraw_id' => $withdrawId,
                'type' => 'email',
                'key' => $payload['pix']['key'],
            ]);

            if (!$isScheduled) {
                $account->balance -= $amount;
                $account->save();

                $this->sendEmailNotification($withdraw, $payload['pix']['key']);
            }

            return [
                'withdraw_id' => $withdrawId,
                'scheduled' => $isScheduled,
                'scheduled_for' => $scheduledFor,
                'amount' => $amount,
            ];
        });
    }

    public function sendEmailNotification(AccountWithdraw $withdraw, string $pixKey): void
    {
        $payload = [
            'to'         => $pixKey,
            'amount'     => $withdraw->amount,
            'created_at' => date('Y-m-d H:i:s'),
            'pix_key'    => $pixKey,
        ];

        $container = ApplicationContext::getContainer();
        $factory = $container->get(DriverFactory::class);
        $driver = $factory->get('default');

        $driver->push(new SendWithdrawEmailJob($payload));
    }
}