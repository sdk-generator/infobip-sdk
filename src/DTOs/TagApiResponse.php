<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class TagApiResponse extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $id;

    public string $name;

    #[ResponseOnly]
    public string $updatedAt;
}
