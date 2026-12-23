<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberRecycling\V02\Check\Post;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public bool $phoneNumberRecycled;
}
