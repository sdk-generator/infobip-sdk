<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AnonymizationType: string
{
    case ASSERTEDIDENTITY = 'ASSERTED_IDENTITY';
    case NONE = 'NONE';
    case PREFERREDIDENTITY = 'PREFERRED_IDENTITY';
    case REMOTEPARTYID = 'REMOTE_PARTY_ID';
}
