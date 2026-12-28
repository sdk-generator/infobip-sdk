<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ViberBotMessage;

use \InfobipSDK\DTOs\{Platform, ViberBotMessageValidityPeriod};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class NonMsisdnMessageFailoverOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;

    public NonMsisdnSmsFailover $smsFailover;

    public ViberBotMessageValidityPeriod $validityPeriod;
}
