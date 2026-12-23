<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TemplateStatus2: string
{
    case APPROVED = 'APPROVED';
    case DECLINED = 'DECLINED';
    case PENDING = 'PENDING';
}
