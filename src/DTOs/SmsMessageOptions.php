<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SmsMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow4 $deliveryTimeWindow;

    public bool $flash;

    public Platform $platform;

    public RegionalOptions3 $regional;

    public ValidityPeriod2 $validityPeriod;
}
