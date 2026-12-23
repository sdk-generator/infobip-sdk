<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AuthenticationTemplatePublicApiRequestCategory: string
{
    case AUTHENTICATION = 'AUTHENTICATION';
    case MARKETING = 'MARKETING';
    case UTILITY = 'UTILITY';
}
