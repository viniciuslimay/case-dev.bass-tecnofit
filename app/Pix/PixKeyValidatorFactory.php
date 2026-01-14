<?php
namespace App\Pix;

use App\Exception\CaseException;

class PixKeyValidatorFactory
{
    public static function make(string $type): PixKeyValidatorInterface
    {
        return match ($type) {
            'email' => new EmailPixKeyValidator(),
            default => throw new CaseException('Tipo de chave PIX não suportado.', 404),
        };
    }
}