<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Pix payment flow type.
 *
 * Used by:
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.PixFlowType
 */
enum PixFlowTypeEnum: string
{
    case APPSWITCH = 'APPSWITCH';
    case COPYPASTE = 'COPYPASTE';
    case REDIRECT = 'REDIRECT';
}
