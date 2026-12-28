<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ExternalIntegrationType: string
{
    case MICROSOFTACS = 'MICROSOFT_ACS';
    case SALESFORCEBYOA = 'SALESFORCE_BYOA';
}
