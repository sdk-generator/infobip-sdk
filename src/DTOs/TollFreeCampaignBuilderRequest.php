<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ShortCodeCampaignBuilderRequest\OptInMethods;
use \InfobipSDK\Enums\ShortCodeCampaignBuilderRequestCampaignType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TollFreeCampaignBuilderRequest extends DTO
{
    #[Required]
    public string $brandId;

    #[Required, Length(min: 1)]
    public string $campaignIntent;

    #[Required]
    public ShortCodeCampaignBuilderRequestCampaignType $campaignType;

    #[Required, Length(min: 1)]
    public string $contactEmail;

    #[Required, Length(min: 1)]
    public OptInMethods $optInMethods;
}
