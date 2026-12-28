<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CampaignBuilderResultOptInArray;
use \InfobipSDK\Enums\{CampaignType, TollFreeUseCase};
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class TollFreeCampaignBuilderResultData extends DTO
{
    public CampaignType $campaignType;

    public CampaignBuilderResultOptInArray $optInMethods;

    public string $privacyPolicySample;

    public string $termsConditionsSample;

    public string $channelNote;

    public TollFreeCampaignBuilderResultMessageFlow $messageFlow;

    #[RequestOnly]
    public string $privacyPolicy;

    #[RequestOnly]
    public string $termsConditions;

    public TollFreeUseCase $useCase;
}
