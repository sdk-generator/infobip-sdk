<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Visual style of the options. `RADIO_BUTTONS` is the classic list selection. `BUTTONS` is a horizontal button layout. Defaults to `RADIO_BUTTONS` when omitted.
 *
 * Used by:
 * - 9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488.ViberQuickReplyOptionsStyle
 */
enum ViberQuickReplyOptionsStyleEnum: string
{
    case BUTTONS = 'BUTTONS';
    case RADIOBUTTONS = 'RADIO_BUTTONS';
}
