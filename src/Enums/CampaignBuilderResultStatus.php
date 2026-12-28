<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CampaignBuilderResultStatus: string
{
    case COMPLETED = 'COMPLETED';
    case FAILED = 'FAILED';
    case PROCESSING = 'PROCESSING';
}
