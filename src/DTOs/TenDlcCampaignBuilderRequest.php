<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    ShortCodeCampaignBuilderRequestOptInMethods, TenDlcCampaignBuilderRequestCampaignAttributes
};
use \InfobipSDK\Enums\CampaignType2;
use \SDKRuntime\Attributes\{Items, Length, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"optInMethods":{"uniqueItems":true},"campaignAttributes":{"uniqueItems":true}}}')]
final class TenDlcCampaignBuilderRequest extends DTO
{
    #[Required]
    public string $brandId;

    #[Required, Length(min: 1)]
    public string $campaignIntent;

    #[Required]
    public CampaignType2 $campaignType;

    #[Required, Length(min: 1)]
    public string $contactEmail;

    #[Required, Items(min: 1)]
    public ShortCodeCampaignBuilderRequestOptInMethods $optInMethods;

    public TenDlcCampaignBuilderRequestCampaignAttributes $campaignAttributes;
}
