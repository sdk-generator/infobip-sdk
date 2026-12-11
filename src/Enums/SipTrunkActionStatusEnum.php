<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of the last action performed on the SIP trunk configuration.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.SipTrunkActionStatus
 */
enum SipTrunkActionStatusEnum: string
{
    case CREATING = 'CREATING';
    case DELETING = 'DELETING';
    case FAILED = 'FAILED';
    case RESET = 'RESET';
    case SUCCESS = 'SUCCESS';
    case UPDATING = 'UPDATING';
}
