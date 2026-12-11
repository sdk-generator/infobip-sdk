<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Explains why the engine stopped capturing.
 *
 * Used by:
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.TerminationReason
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.TerminationReason
 */
enum TerminationReasonEnum: string
{
    case HANGUP = 'HANGUP';
    case KEYPHRASE = 'KEY_PHRASE';
    case SILENCE = 'SILENCE';
    case TIMEOUT = 'TIMEOUT';
}
