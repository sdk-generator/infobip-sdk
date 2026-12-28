<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\StatisticsResponse\ErrorInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StatisticsResponse extends DTO
{
    #[Required]
    public int $delivered;

    #[Required]
    public DeliveryInfo $delivery;

    #[Required]
    public ErrorInfo $errors;

    #[Required]
    public int $seen;

    #[Required]
    public int $totalSent;
}
