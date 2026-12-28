<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions\Get;

enum ActionType: string
{
    case HTTPFORWARD = 'HTTP_FORWARD';
    case PULL = 'PULL';
}
