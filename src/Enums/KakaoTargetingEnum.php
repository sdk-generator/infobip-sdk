<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Sets the target audience that will receive the message. Targeting types: `ALL_CONSENT` is for messages to marketing-opted users with opt-out notice to non-friends and direct delivery to friends; `NON_FRIENDS` is for messages exclusively to non-friends with opt-out; `TARGETED_FRIENDS` is for channel friends via phone number or list upload (without template variables for uploads).
 *
 * Used by:
 * - 3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c.KakaoTargeting
 */
enum KakaoTargetingEnum: string
{
    case ALLCONSENT = 'ALL_CONSENT';
    case NONFRIENDS = 'NON_FRIENDS';
    case TARGETEDFRIENDS = 'TARGETED_FRIENDS';
}
