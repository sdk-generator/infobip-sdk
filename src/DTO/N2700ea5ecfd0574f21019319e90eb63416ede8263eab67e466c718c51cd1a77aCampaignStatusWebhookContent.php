<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignStatusWebhookContentRejectionDetails;
use \InfobipSDK\Enums\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aWebhookCampaignStage;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignStatusWebhookContent extends DTO
{
    public string $campaignId;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aWebhookCampaignStage $campaignStatus;

    public string $rejectionDate;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignStatusWebhookContentRejectionDetails $rejectionDetails;

    public string $rejectionReasons;

    public string $tcrId;
}
