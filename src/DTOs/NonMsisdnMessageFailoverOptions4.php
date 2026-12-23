<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class NonMsisdnMessageFailoverOptions4 extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow12 $deliveryTimeWindow;

    public Platform $platform;

    public NonMsisdnSmsFailover5 $smsFailover;

    public ValidityPeriod2 $validityPeriod;
}
