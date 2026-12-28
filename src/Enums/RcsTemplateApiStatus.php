<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsTemplateApiStatus: string
{
    case APPROVED = 'APPROVED';
    case APPROVEDINPROGRESS = 'APPROVED_IN_PROGRESS';
    case APPROVEDPARTIALLY = 'APPROVED_PARTIALLY';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
    case SUSPENDED = 'SUSPENDED';
}
