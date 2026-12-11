<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Visibility of the call icon in the WhatsApp app.<br>`DEFAULT` - The call icon is shown according to Meta defaults.<br>`DISABLE_ALL` - The call icon is hidden.
 *
 * Used by:
 * - 6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980.CallIconVisibility
 */
enum CallIconVisibilityEnum: string
{
    case DEFAULT_ = 'DEFAULT';
    case DISABLEALL = 'DISABLE_ALL';
}
