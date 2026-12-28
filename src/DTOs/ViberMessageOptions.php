<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Viber\Resource2\Messages\Post\{DefaultSmsFailover, DeliveryTimeWindow};
use \InfobipSDK\Enums\Label;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ViberMessageOptions extends DTO
{
    public bool $activationCheck;

    public bool $applySessionRate;

    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public Label $label;

    public Platform $platform;

    public DefaultSmsFailover $smsFailover;

    public bool $toPrimaryDeviceOnly;

    #[Length(min: 1, max: 100)]
    public string $trackingData;

    public KakaoSangdamValidityPeriod $validityPeriod;
}
