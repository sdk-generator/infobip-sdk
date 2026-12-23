<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V0\Verify\Post;

use \InfobipSDK\Enums\Camara\NumberVerification\V0\Verify\Post\{Response404Code, Response404Message, Response404Status};
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public Response404Code $code;

    public Response404Message $message;

    public Response404Status $status;
}
