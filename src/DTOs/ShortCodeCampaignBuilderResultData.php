<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ShortCodeCampaignBuilderResultDataCta, ShortCodeCampaignBuilderResultDataOptInMethods};
use \InfobipSDK\Enums\{CampaignType, ShortCodeUseCase};
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class ShortCodeCampaignBuilderResultData extends DTO
{
    public CampaignType $campaignType;

    public ShortCodeCampaignBuilderResultDataOptInMethods $optInMethods;

    public string $privacyPolicySample;

    public string $termsConditionsSample;

    public ShortCodeCampaignBuilderResultDataCta $cta;

    public ShortCodeCampaignBuilderResultMessageFlow $messageFlow;

    #[RequestOnly]
    public string $privacyPolicy;

    #[RequestOnly]
    public string $termsConditions;

    public ShortCodeUseCase $useCase;
}
