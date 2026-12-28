<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\TikTokMessageOptions\{DefaultSmsFailover, DeliveryTimeWindow};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TikTokMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;

    public DefaultSmsFailover $smsFailover;

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
