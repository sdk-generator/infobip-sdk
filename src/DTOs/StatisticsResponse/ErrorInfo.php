<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\StatisticsResponse;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ErrorInfo extends DTO
{
    #[Required]
    public int $cloud;

    #[Required]
    public int $expired;

    #[Required]
    public int $registration;
}
