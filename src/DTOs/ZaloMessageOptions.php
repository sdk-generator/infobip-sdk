<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloMessageOptionsSendingMode;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ZaloMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow11 $deliveryTimeWindow;

    public bool $encrypted;

    public Platform $platform;

    public ZaloMessageOptionsSendingMode $sendingMode;

    public NonMsisdnSmsFailover4 $smsFailover;

    public ValidityPeriod2 $validityPeriod;
}
