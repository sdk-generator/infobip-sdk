<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\ActionResponse;

enum ActionType: string
{
    case HTTPFORWARD = 'HTTP_FORWARD';
    case PULL = 'PULL';
}
