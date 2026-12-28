<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Zalo;

enum TemplateStatus: string
{
    case ALL = 'ALL';
    case DISABLED = 'DISABLED';
    case ENABLED = 'ENABLED';
    case PENDINGREVIEW = 'PENDING_REVIEW';
    case REJECTED = 'REJECTED';
}
