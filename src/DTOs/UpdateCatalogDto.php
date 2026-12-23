<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateCatalogDto extends DTO
{
    public ?string $description;

    public ?string $name;
}
