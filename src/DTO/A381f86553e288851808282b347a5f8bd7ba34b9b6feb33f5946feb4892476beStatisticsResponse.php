<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class A381f86553e288851808282b347a5f8bd7ba34b9b6feb33f5946feb4892476beStatisticsResponse extends DTO
{
    #[Required]
    public int $delivered;

    #[Required]
    public N999e23a63911c41e6f288f288564c4bc2e6a35a6f2a9edba53ecac8c52fe9339DeliveryInfo $delivery;

    #[Required]
    public N999e23a63911c41e6f288f288564c4bc2e6a35a6f2a9edba53ecac8c52fe9339ErrorInfo $errors;

    #[Required]
    public int $seen;

    #[Required]
    public int $totalSent;
}
