<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiTrafficType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ViberMessageOptions extends DTO
{
    public bool $activationCheck;

    public bool $applySessionRate;

    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow18 $deliveryTimeWindow;

    public MessagesApiTrafficType $label;

    public Platform $platform;

    public DefaultSmsFailover4 $smsFailover;

    public bool $toPrimaryDeviceOnly;

    #[Length(min: 1, max: 100)]
    public string $trackingData;

    public ValidityPeriod2 $validityPeriod;
}
