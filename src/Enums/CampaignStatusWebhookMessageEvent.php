<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CampaignStatusWebhookMessageEvent: string
{
    case CAMPAIGNSTATUSUPDATE = 'CAMPAIGN_STATUS_UPDATE';
}
