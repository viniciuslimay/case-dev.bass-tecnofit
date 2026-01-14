<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\WithdrawService;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\PostMapping;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;

#[Controller(prefix: '/account')]
class AccountWithdrawController
{
    #[Inject]
    protected WithdrawService $withdrawService;

    #[PostMapping(path: '{accountId}/balance/withdraw')]
    public function withdraw(string $accountId, RequestInterface $request, ResponseInterface $response) 
    {
        $data = $request->all();
        $result = $this->withdrawService->execute(accountId: $accountId, payload: $data);

        return $response->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}
