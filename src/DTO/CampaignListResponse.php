<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CampaignListResponseCampaigns;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CampaignListResponse extends DTO
{
    #[Required]
    public CampaignListResponseCampaigns $campaigns;
}
