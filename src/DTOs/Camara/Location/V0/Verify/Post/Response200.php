<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\Location\V0\Verify\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public bool $verificationResult;
}
