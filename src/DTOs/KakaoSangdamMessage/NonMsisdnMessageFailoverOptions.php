<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoSangdamMessage;

use \InfobipSDK\DTOs\{KakaoSangdamMessageValidityPeriod, Platform};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class NonMsisdnMessageFailoverOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;

    public NonMsisdnSmsFailover $smsFailover;

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
