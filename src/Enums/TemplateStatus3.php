<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TemplateStatus3: string
{
    case APPROVED = 'APPROVED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}
