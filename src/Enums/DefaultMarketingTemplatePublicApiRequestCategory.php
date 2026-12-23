<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DefaultMarketingTemplatePublicApiRequestCategory: string
{
    case AUTHENTICATION = 'AUTHENTICATION';
    case MARKETING = 'MARKETING';
    case UTILITY = 'UTILITY';
}
