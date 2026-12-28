<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\TemplateUpdateEvent;

enum TemplateStatus: string
{
    case APPROVED = 'APPROVED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}
