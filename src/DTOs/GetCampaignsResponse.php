<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GetCampaignResponseArray;
use \SDKRuntime\Models\DTO;

final class GetCampaignsResponse extends DTO
{
    public GetCampaignResponseArray $campaigns;
}
