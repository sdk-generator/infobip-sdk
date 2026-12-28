<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\CollectableApiModel;

enum Action: string
{
    case CALLBACK = 'CALLBACK';
    case RETURNTOIVR = 'RETURN_TO_IVR';
}
