<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberTemplateResponseTemplateStatus: string
{
    case APPROVED = 'APPROVED';
    case DECLINED = 'DECLINED';
    case PENDING = 'PENDING';
}
