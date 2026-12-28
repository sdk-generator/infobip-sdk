<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum KakaoTargeting: string
{
    case ALLCONSENT = 'ALL_CONSENT';
    case NONFRIENDS = 'NON_FRIENDS';
    case TARGETEDFRIENDS = 'TARGETED_FRIENDS';
}
