<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\Dcql\Verify\Post;

use \InfobipSDK\Enums\Camara\NumberVerification\V2\Dcql\Verify\Post\{
    Response500Code, Response500Message, Response500Status
};
use \SDKRuntime\Models\DTO;

final class Response500 extends DTO
{
    public Response500Code $code;

    public Response500Message $message;

    public Response500Status $status;
}
