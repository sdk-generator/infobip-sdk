<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\Dcql\DevicePhoneNumber\Post;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CamaraNotFoundErrorResponse extends DTO
{
    public string $code;

    public string $message;

    #[Format('int32')]
    public int $status;
}
