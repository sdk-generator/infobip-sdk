<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ErrorDetailPayload;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ErrorDetail extends DTO
{
    #[Required]
    public string $message;

    public ErrorDetailPayload $payload;

    #[Required]
    public string $property;
}
