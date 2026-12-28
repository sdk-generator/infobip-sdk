<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ShortCodeCampaignBuilderRequest\{CampaignAttributes, CtaMethods, OptInMethods};
use \InfobipSDK\Enums\ShortCodeCampaignBuilderRequestCampaignType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ShortCodeCampaignBuilderRequest extends DTO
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

    public CampaignAttributes $campaignAttributes;

    public string $contactPhone;

    #[Required, Length(min: 1)]
    public CtaMethods $ctaMethods;
}
