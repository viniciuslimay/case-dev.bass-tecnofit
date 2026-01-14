<?php

declare(strict_types=1);

namespace App\Crontab;

use App\Model\Account;
use App\Model\AccountWithdraw;
use App\Service\WithdrawService;
use Hyperf\Crontab\Annotation\Crontab;
use Hyperf\DbConnection\Db;
use Hyperf\Context\ApplicationContext;
use Carbon\Carbon;

#[Crontab(name: "ProcessWithdraw", rule: "* * * * *", callback: "execute", memo: "Processa saques agendados")]
class WithdrawScheduleCron
{
    public function execute()
    {
        $withdraws = AccountWithdraw::where('scheduled', true)
            ->where('done', false)
            ->where('error', false)
            ->where('scheduled_for', '<=', Carbon::now()->toDateTimeString())
            ->get();

        foreach ($withdraws as $withdraw) {
            $this->process($withdraw);
        }
    }

    private function process(AccountWithdraw $withdraw)
    {
        Db::beginTransaction();
        try {
            $account = Account::where('id', $withdraw->account_id)->lockForUpdate()->first();

            if ($account->balance < $withdraw->amount) {
                $withdraw->error = true;
                $withdraw->error_reason = "Saldo insuficiente no momento do processamento agendado.";
                $withdraw->done = true;
                $withdraw->save();
                Db::commit();
                return;
            }

            $account->balance -= $withdraw->amount;
            $account->save();

            $withdraw->done = true;
            $withdraw->save();

            Db::commit();

            $pixData = AccountWithdraw::where('account_withdraw_id', $withdraw->id)->first();
            $withdrawService = ApplicationContext::getContainer()->get(WithdrawService::class);
            $withdrawService->sendEmailNotification($withdraw, $pixData->key);

        } catch (\Throwable $e) {
            Db::rollBack();
        }
    }
}