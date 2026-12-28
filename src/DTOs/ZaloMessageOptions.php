<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Zalo\Resource2\Messages\Post\{DeliveryTimeWindow, NonMsisdnSmsFailover};
use \InfobipSDK\Enums\ZaloMessageOptionsSendingMode;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ZaloMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public bool $encrypted;

    public Platform $platform;

    public ZaloMessageOptionsSendingMode $sendingMode;

    public NonMsisdnSmsFailover $smsFailover;

    public KakaoSangdamValidityPeriod $validityPeriod;
}
