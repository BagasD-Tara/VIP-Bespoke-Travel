<?php

namespace App\Services;

use RuntimeException;

class JwtException extends RuntimeException
{
    public const CODE_INVALID = 4011;
    public const CODE_EXPIRED = 4012;
}

