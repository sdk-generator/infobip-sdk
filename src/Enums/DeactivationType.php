<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DeactivationType: string
{
    case DEACTIVATION = 'DEACTIVATION';
    case REACTIVATION = 'REACTIVATION';
    case SUSPENSION = 'SUSPENSION';
}
