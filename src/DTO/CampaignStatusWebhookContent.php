<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CampaignStatusWebhookContentRejectionDetails;
use \InfobipSDK\Enums\WebhookCampaignStage;
use \SDKRuntime\Models\DTO;

final class CampaignStatusWebhookContent extends DTO
{
    public string $campaignId;

    public WebhookCampaignStage $campaignStatus;

    public string $rejectionDate;

    public CampaignStatusWebhookContentRejectionDetails $rejectionDetails;

    public string $rejectionReasons;

    public string $tcrId;
}
