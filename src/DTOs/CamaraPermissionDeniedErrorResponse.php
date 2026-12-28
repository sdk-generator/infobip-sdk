<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CamaraPermissionDeniedErrorResponse extends DTO
{
    public string $code;

    public string $message;

    #[Format('int32')]
    public int $status;
}
