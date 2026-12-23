<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryInfo extends DTO
{
    #[Required]
    public float $rate;

    #[Required]
    public int $time;
}
