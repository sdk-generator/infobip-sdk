<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WebhookCampaignStage: string
{
    case APPROVEDBYINTERNALREVIEWER = 'APPROVED_BY_INTERNAL_REVIEWER';
    case DEREGISTERED = 'DEREGISTERED';
    case REGISTERED = 'REGISTERED';
    case REJECTED = 'REJECTED';
    case SUBMITTED = 'SUBMITTED';
}
