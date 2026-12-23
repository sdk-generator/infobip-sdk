<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderResultDataCta,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderResultDataOptInMethods
};
use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignType,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeUseCase
};
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderResultData extends DTO
{
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignType $campaignType;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderResultDataOptInMethods $optInMethods;

    public string $privacyPolicySample;

    public string $termsConditionsSample;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderResultDataCta $cta;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeCampaignBuilderResultMessageFlow $messageFlow;

    #[RequestOnly]
    public string $privacyPolicy;

    #[RequestOnly]
    public string $termsConditions;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aShortCodeUseCase $useCase;
}
