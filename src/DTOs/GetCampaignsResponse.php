<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GetCampaignsResponseCampaigns;
use \SDKRuntime\Models\DTO;

final class GetCampaignsResponse extends DTO
{
    public GetCampaignsResponseCampaigns $campaigns;
}
