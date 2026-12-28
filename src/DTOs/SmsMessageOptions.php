<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Sms\Resource3\Messages\Post\{DeliveryTimeWindow, RegionalOptions};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SmsMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public bool $flash;

    public Platform $platform;

    public RegionalOptions $regional;

    public KakaoSangdamValidityPeriod $validityPeriod;
}
