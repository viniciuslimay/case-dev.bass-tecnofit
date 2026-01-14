<?php
namespace App\Exception\Handler;

use App\Exception\CaseException;
use Hyperf\ExceptionHandler\ExceptionHandler;
use Hyperf\HttpServer\Response;
use Psr\Http\Message\ResponseInterface;
use Throwable;

class CaseExceptionHandler extends ExceptionHandler
{
    protected Response $response;

    public function __construct(Response $response)
    {
        $this->response = $response;
    }

    public function handle(Throwable $throwable, ResponseInterface $response)
    {
        $this->stopPropagation();

        return $this->response
            ->json([
                'success' => false,
                'message' => $throwable->getMessage(),
            ])
            ->withStatus($throwable->getStatusCode());
    }

    public function isValid(Throwable $throwable): bool
    {
        return $throwable instanceof CaseException;
    }
}
