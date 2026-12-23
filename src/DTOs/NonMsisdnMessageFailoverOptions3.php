<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class NonMsisdnMessageFailoverOptions3 extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow10 $deliveryTimeWindow;

    public Platform $platform;

    public NonMsisdnSmsFailover3 $smsFailover;

    public ValidityPeriod2 $validityPeriod;
}
