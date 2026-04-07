<?php

namespace App\Http\Services\Signers;

use Illuminate\Http\Request;

interface Signer
{
    public function getSign(): string;
}
