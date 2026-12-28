<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Ivr\Resource1\Messages\Post;

use \InfobipSDK\Collections\Voice\Ivr\Resource1\Messages\Post\DeliveryTimeWindow\Days;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryTimeWindow extends DTO
{
    public Days $days;

    #[Required]
    public DeliveryTime $from;

    #[Required]
    public DeliveryTime $to;
}
