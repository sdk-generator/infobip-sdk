<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Email\Resource4\Messages\Post\DeliveryTimeWindow;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class EmailMessageOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public Platform $platform;

    public KakaoSangdamValidityPeriod $validityPeriod;
}
