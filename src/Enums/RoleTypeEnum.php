<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.RoleType
 */
enum RoleTypeEnum: string
{
    case ADVISOR = 'ADVISOR';
    case AUDITOR = 'AUDITOR';
    case DEFAULT_ = 'DEFAULT';
    case LISTENER = 'LISTENER';
    case MONITOR = 'MONITOR';
}
