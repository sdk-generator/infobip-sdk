<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\HangupSource;

/**
 * Hangup source indicates who terminated the call: PLATFORM, API, or one of the participants (CALLER or CALLEE).
 *
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.HangupSource
 */
enum N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Enum: string
{
    case API = 'API';
    case CALLEE = 'CALLEE';
    case CALLER = 'CALLER';
    case PLATFORM = 'PLATFORM';
}
