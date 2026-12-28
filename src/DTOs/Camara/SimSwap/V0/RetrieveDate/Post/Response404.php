<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\SimSwap\V0\RetrieveDate\Post;

use \InfobipSDK\Enums\Camara\SimSwap\V0\RetrieveDate\Post\{Response404Code, Response404Message, Response404Status};
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public Response404Code $code;

    public Response404Message $message;

    public Response404Status $status;
}
