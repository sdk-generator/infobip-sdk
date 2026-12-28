<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Advanced\Post;

use \InfobipSDK\Collections\Tts\Resource3\Advanced\Post\DeliveryTimeWindow\Days;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    #[Required, Length(min: 1)]
    public Days $days;

    #[Required]
    public DeliveryTime $from;

    #[Required]
    public DeliveryTime $to;
}
