<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * In the case of a video call on mobile phones camera will be back or front depending on this value. It is 'FRONT' by default.
 *
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.CameraFacingMode
 */
enum CameraFacingModeEnum: string
{
    case BACK = 'BACK';
    case FRONT = 'FRONT';
}
