<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TikTokMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow21 $deliveryTimeWindow;

    public Platform $platform;

    public DefaultSmsFailover6 $smsFailover;

    public ValidityPeriod2 $validityPeriod;
}
