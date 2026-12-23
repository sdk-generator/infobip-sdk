<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\Dcql\Verify\Post;

use \InfobipSDK\Enums\Camara\NumberVerification\V2\Dcql\Verify\Post\{
    Response400Code, Response400Message, Response400Status
};
use \SDKRuntime\Models\DTO;

final class Response400 extends DTO
{
    public Response400Code $code;

    public Response400Message $message;

    public Response400Status $status;
}
