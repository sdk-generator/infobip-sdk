<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderRequestCtaMethods,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderRequestOptInMethods,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderRequestd5e28b29b93b3076
};
use \InfobipSDK\Enums\CampaignType;
use \SDKRuntime\Attributes\{Items, Length, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"optInMethods":{"uniqueItems":true},"campaignAttributes":{"uniqueItems":true},"ctaMethods":{"uniqueItems":true}}}')]
final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderRequest extends DTO
{
    #[Required]
    public string $brandId;

    #[Required, Length(min: 1)]
    public string $campaignIntent;

    #[Required]
    public CampaignType $campaignType;

    #[Required, Length(min: 1)]
    public string $contactEmail;

    #[Required, Items(min: 1)]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderRequestOptInMethods $optInMethods;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderRequestd5e28b29b93b3076 $campaignAttributes;

    public string $contactPhone;

    #[Items(min: 1)]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderRequestCtaMethods $ctaMethods;
}
