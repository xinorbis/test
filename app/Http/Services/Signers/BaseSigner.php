<?php

namespace App\Http\Services\Signers;

abstract class BaseSigner implements Signer
{
    protected $signingData = [];
    protected $sign = '';
}
