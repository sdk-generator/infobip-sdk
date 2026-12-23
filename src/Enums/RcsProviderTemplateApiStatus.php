<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsProviderTemplateApiStatus: string
{
    case APPROVED = 'APPROVED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
    case SUSPENDED = 'SUSPENDED';
}
