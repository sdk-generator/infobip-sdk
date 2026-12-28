<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Rcs\Resource1\Events\Post\DeliveryTimeWindow;
use \InfobipSDK\DTOs\Rcs\Resource2\Messages\Post\DefaultSmsFailover;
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
