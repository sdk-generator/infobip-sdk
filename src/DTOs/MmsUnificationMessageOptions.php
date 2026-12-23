<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, RequestOnly};
use \SDKRuntime\Models\DTO;

final class MmsUnificationMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    #[RequestOnly]
    public DeliveryTimeWindow22 $deliveryTimeWindow;

    public Platform $platform;

    public MmsUnificationRegionalOptions $regional;

    public MmsUnificationSmsFailover $smsFailover;

    public ValidityPeriod2 $validityPeriod;
}
