<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Tags\ByName\Get;

use \SDKRuntime\Attributes\{Length, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    #[Length(min: 0, max: 2048)]
    public string $description;

    #[ResponseOnly]
    public int $id;

    #[ResponseOnly]
    public string $modifiedAt;

    public string $name;
}
