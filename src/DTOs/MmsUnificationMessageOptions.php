<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\MmsAdvancedMessage\DeliveryTimeWindow;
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

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
