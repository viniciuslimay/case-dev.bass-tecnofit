<?php
namespace App\Pix;

use App\Exception\CaseException;

class EmailPixKeyValidator implements PixKeyValidatorInterface
{
    public function validate(string $key): void
    {
        if (!filter_var($key, FILTER_VALIDATE_EMAIL)) {
            throw new CaseException('Chave PIX email inválida.', 404);
        }
    }
}