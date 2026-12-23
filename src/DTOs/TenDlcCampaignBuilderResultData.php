<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ShortCodeCampaignBuilderResultDataOptInMethods;
use \InfobipSDK\Enums\{CampaignType, TenDlcUseCase};
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class TenDlcCampaignBuilderResultData extends DTO
{
    public CampaignType $campaignType;

    public ShortCodeCampaignBuilderResultDataOptInMethods $optInMethods;

    public string $privacyPolicySample;

    public string $termsConditionsSample;

    public TenDlcCampaignBuilderResultMessageFlow $messageFlow;

    #[RequestOnly]
    public string $privacyPolicy;

    #[RequestOnly]
    public string $termsConditions;

    public TenDlcUseCase $useCase;
}
