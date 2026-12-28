<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{CampaignBuilderResultCtaArray, CampaignBuilderResultOptInArray};
use \InfobipSDK\Enums\{CampaignType, ShortCodeUseCase};
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class ShortCodeCampaignBuilderResultData extends DTO
{
    public CampaignType $campaignType;

    public CampaignBuilderResultOptInArray $optInMethods;

    public string $privacyPolicySample;

    public string $termsConditionsSample;

    public CampaignBuilderResultCtaArray $cta;

    public ShortCodeCampaignBuilderResultMessageFlow $messageFlow;

    #[RequestOnly]
    public string $privacyPolicy;

    #[RequestOnly]
    public string $termsConditions;

    public ShortCodeUseCase $useCase;
}
