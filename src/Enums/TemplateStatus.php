<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TemplateStatus: string
{
    case APPROVED = 'APPROVED';
    case DECLINED = 'DECLINED';
    case PENDING = 'PENDING';
}
