<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTrafficType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberMessageOptions extends DTO
{
    public bool $activationCheck;

    public bool $applySessionRate;

    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488DeliveryTimeWindow $deliveryTimeWindow;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTrafficType $label;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488Platform $platform;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488DefaultSmsFailover $smsFailover;

    public bool $toPrimaryDeviceOnly;

    #[Length(min: 1, max: 100)]
    public string $trackingData;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ValidityPeriod $validityPeriod;
}
