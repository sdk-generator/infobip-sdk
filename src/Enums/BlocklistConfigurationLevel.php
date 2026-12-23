<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BlocklistConfigurationLevel: string
{
    case FROMDOMAIN = 'FROM_DOMAIN';
    case FROMSENDER = 'FROM_SENDER';
}
