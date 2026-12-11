<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Preferred presentation of anonymized calls.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.AnonymizationType
 */
enum AnonymizationTypeEnum: string
{
    case ASSERTEDIDENTITY = 'ASSERTED_IDENTITY';
    case NONE = 'NONE';
    case PREFERREDIDENTITY = 'PREFERRED_IDENTITY';
    case REMOTEPARTYID = 'REMOTE_PARTY_ID';
}
