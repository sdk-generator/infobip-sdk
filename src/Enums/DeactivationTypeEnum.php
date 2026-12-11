<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the activation information. Potential values are: <br />    DEACTIVATION - number was deactivated. All messaging to this number must stop. <br />  ACTIVATION - number was activated after being deactivated previously. These numbers must opt-in again to a program to begin any messaging activity. <br />  SUSPENSION - number got suspended. Messaging to this number must be suspended. <br />  REACTIVATION - number was reactivated after being previously suspended. Messaging to this number can resume. <br />
 *
 * Used by:
 * - 8018948352e80bbff88731d9fb43f611b84a58f2b44c304c63a8e4ae9c4bd661.DeactivationType
 */
enum DeactivationTypeEnum: string
{
    case DEACTIVATION = 'DEACTIVATION';
    case REACTIVATION = 'REACTIVATION';
    case SUSPENSION = 'SUSPENSION';
}
