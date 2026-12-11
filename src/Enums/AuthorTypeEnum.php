<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Indicates if the message was written by the agent, bot, or the system.
 *
 * Used by:
 * - e89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2.AuthorType
 */
enum AuthorTypeEnum: string
{
    case AGENT = 'AGENT';
    case BOT = 'BOT';
    case CUSTOMER = 'CUSTOMER';
    case SYSTEM = 'SYSTEM';
}
