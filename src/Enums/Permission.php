<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Permission: string
{
    case ALL = 'ALL';
    case EXTERNALINTEGRATIONS = 'EXTERNAL_INTEGRATIONS';
    case PEOPLEEVENTSPUBLICCLIENT = 'PEOPLE_EVENTS_PUBLIC_CLIENT';
    case PUSHCLIENT = 'PUSH_CLIENT';
    case TFA = 'TFA';
}
