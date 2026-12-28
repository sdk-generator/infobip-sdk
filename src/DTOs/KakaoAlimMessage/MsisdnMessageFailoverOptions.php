<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoAlimMessage;

use \InfobipSDK\DTOs\{KakaoSangdamMessageValidityPeriod, Platform};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class MsisdnMessageFailoverOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;

    public DefaultSmsFailover $smsFailover;

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
