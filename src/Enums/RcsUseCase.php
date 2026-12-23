<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsUseCase: string
{
    case MULTIUSE = 'MULTI_USE';
    case OTP = 'OTP';
    case PROMOTIONAL = 'PROMOTIONAL';
    case TRANSACTIONAL = 'TRANSACTIONAL';
}
