<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ApiFactValueType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FactApiResponse extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $description;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public string $updatedAt;

    #[Required]
    public ApiFactValueType $valueType;
}
