<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Mms\Resource1\Advanced\Post\DeliveryTimeWindow;
use \SDKRuntime\Attributes\{Length, RequestOnly};
use \SDKRuntime\Models\DTO;

final class MmsUnificationMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    #[RequestOnly]
    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;

    public MmsUnificationRegionalOptions $regional;

    public MmsUnificationSmsFailover $smsFailover;

    public KakaoSangdamValidityPeriod $validityPeriod;
}
