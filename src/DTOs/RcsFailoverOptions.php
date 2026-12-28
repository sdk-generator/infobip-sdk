<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\RcsEventOptions\DeliveryTimeWindow;
use \InfobipSDK\DTOs\RcsFailoverOptions\DefaultSmsFailover;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class RcsFailoverOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public RcsMmsFailover $mmsFailover;

    public Platform $platform;

    public DefaultSmsFailover $smsFailover;

    public RcsValidityPeriod $validityPeriod;
}
