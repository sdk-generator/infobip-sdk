<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoSangdam\Resource1\Messages\Post;

use \InfobipSDK\Collections\KakaoSangdam\Resource1\Messages\Post\DeliveryTimeWindow\Days;
use \InfobipSDK\DTOs\DeliveryTime;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    #[Required, Length(min: 1)]
    public Days $days;

    public DeliveryTime $from;

    public DeliveryTime $to;
}
