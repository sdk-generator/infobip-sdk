<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Use case for the sender. Following use cases are available:
 * * `OTP`: Used for senders that only send one time passwords.
 * * `TRANSACTIONAL`: Used for senders that send only essential, necessary and time-sensitive messages.
 * * `PROMOTIONAL`: Used for senders that send promotional messages.
 * * `MULTI_USE`: Used for senders that have multiple use cases.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.RcsUseCase
 */
enum RcsUseCaseEnum: string
{
    case MULTIUSE = 'MULTI_USE';
    case OTP = 'OTP';
    case PROMOTIONAL = 'PROMOTIONAL';
    case TRANSACTIONAL = 'TRANSACTIONAL';
}
