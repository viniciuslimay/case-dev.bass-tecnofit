<?php
namespace App\Pix;

interface PixKeyValidatorInterface
{
    public function validate(string $key): void;
}