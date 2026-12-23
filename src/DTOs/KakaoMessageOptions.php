<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoTargeting;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class KakaoMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow9 $deliveryTimeWindow;

    public Platform $platform;

    public DefaultSmsFailover3 $smsFailover;

    public KakaoTargeting $targeting;

    public ValidityPeriod2 $validityPeriod;
}
