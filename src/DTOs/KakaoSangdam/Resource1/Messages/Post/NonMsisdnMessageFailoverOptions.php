<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoSangdam\Resource1\Messages\Post;

use \InfobipSDK\DTOs\{KakaoSangdamValidityPeriod, Platform};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class NonMsisdnMessageFailoverOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;

    public NonMsisdnSmsFailover $smsFailover;

    public KakaoSangdamValidityPeriod $validityPeriod;
}
