<?php

namespace App\Http\Validators;

abstract class BaseValidator
{
    protected static bool $status = false;
    protected static array $errors = [];

    abstract public static function validate(array $payment): array;
}
