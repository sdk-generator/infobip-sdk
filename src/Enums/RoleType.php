<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RoleType: string
{
    case ADVISOR = 'ADVISOR';
    case AUDITOR = 'AUDITOR';
    case DEFAULTModel = 'DEFAULT';
    case LISTENER = 'LISTENER';
    case MONITOR = 'MONITOR';
}
