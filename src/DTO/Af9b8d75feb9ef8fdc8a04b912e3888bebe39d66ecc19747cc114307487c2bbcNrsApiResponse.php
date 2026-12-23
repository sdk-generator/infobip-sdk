<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcResponseStatus,
    N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcNrsApiResponse extends DTO
{
    public ?bool $botLikeBehavior;

    public ?Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcCarrierInfo $carrierInfo;

    public ?Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcNumberVelocity $numberVelocity;

    public ?Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcRangeVelocity $rangeVelocity;

    #[Required]
    public string $requestId;

    public ?N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk $riskLevel;

    #[Required]
    public Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcResponseStatus $status;

    public ?Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcTenure $tenure;

    public ?bool $trustedInteraction;
}
