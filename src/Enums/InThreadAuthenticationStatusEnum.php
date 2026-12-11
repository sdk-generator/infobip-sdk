<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of the authentication attempt.
 *
 * Used by:
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.InThreadAuthenticationStatus
 */
enum InThreadAuthenticationStatusEnum: string
{
    case INTERACTIONCANCELED = 'INTERACTION_CANCELED';
    case UNKNOWN = 'UNKNOWN';
    case UNSUPPORTED = 'UNSUPPORTED';
    case VERIFICATIONFAILED = 'VERIFICATION_FAILED';
    case VERIFIED = 'VERIFIED';
}
