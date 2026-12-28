<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V0\Authorize\Get;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CamaraUnauthenticatedErrorResponse extends DTO
{
    public string $code;

    public string $message;

    #[Format('int32')]
    public int $status;
}
