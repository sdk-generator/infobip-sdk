<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ErrorDetailsItemResponse extends DTO
{
    #[Required]
    public string $message;

    #[Required]
    public string $property;
}
