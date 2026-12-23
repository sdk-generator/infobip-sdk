<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    ShortCodeCampaignBuilderRequestCampaignAttributes, ShortCodeCampaignBuilderRequestCtaMethods,
    ShortCodeCampaignBuilderRequestOptInMethods
};
use \InfobipSDK\Enums\ShortCodeCampaignBuilderRequestCampaignType;
use \SDKRuntime\Attributes\{Items, Length, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"optInMethods":{"uniqueItems":true},"campaignAttributes":{"uniqueItems":true},"ctaMethods":{"uniqueItems":true}}}')]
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

    #[Required, Items(min: 1)]
    public ShortCodeCampaignBuilderRequestOptInMethods $optInMethods;

    public ShortCodeCampaignBuilderRequestCampaignAttributes $campaignAttributes;

    public string $contactPhone;

    #[Items(min: 1)]
    public ShortCodeCampaignBuilderRequestCtaMethods $ctaMethods;
}
