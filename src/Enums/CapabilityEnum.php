<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Identifies Apple Messages for Business features supported by the customer’s device.
 *
 * Used by:
 * - 91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14.Capability
 */
enum CapabilityEnum: string
{
    case AUTHENTICATIONREQUEST = 'AUTHENTICATION_REQUEST';
    case FORM = 'FORM';
    case LISTPICKER = 'LIST_PICKER';
    case QUICKREPLY = 'QUICK_REPLY';
    case TIMEPICKER = 'TIME_PICKER';
}
