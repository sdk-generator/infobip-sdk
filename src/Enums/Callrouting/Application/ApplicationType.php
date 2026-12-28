<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Callrouting\Application;

enum ApplicationType: string
{
    case CALLSAPPLICATION = 'CALLS_APPLICATION';
    case INFOBIPAPPLICATION = 'INFOBIP_APPLICATION';
}
