<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SipTrunkActionStatus: string
{
    case CREATING = 'CREATING';
    case DELETING = 'DELETING';
    case FAILED = 'FAILED';
    case RESET = 'RESET';
    case SUCCESS = 'SUCCESS';
    case UPDATING = 'UPDATING';
}
