<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ApiRisk, ResponseStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NrsApiResponse extends DTO
{
    public ?bool $botLikeBehavior;

    public ?CarrierInfo $carrierInfo;

    public ?NumberVelocity $numberVelocity;

    public ?RangeVelocity $rangeVelocity;

    #[Required]
    public string $requestId;

    public ?ApiRisk $riskLevel;

    #[Required]
    public ResponseStatus $status;

    public ?Tenure $tenure;

    public ?bool $trustedInteraction;
}
