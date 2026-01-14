<?php
namespace App\Controller;

use App\Service\AccountService;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Contract\RequestInterface;

class AccountController
{
    public function __construct(
        private AccountService $service
    ) {}

    public function store(RequestInterface $request)
    {
        $name = trim($request->input('name'));
        $balance = trim($request->input('balance'));
        
        if (! $name) {
            return [
                'success' => false,
                'message' => 'Nome é obrigatório.',
            ];
        }

        $account = $this->service->create($name, $balance);

        return [
            'success' => true,
            'data' => [
                'id' => $account->id,
                'name' => $account->name,
                'balance' => $account->balance,
            ],
        ];
    }
}
