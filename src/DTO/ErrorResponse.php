<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ErrorResponse extends DTO
{
    public string $errorDetails;
}
