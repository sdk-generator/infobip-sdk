<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CatalogTypes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CatalogDto extends DTO
{
    #[Required]
    public string $description;

    #[Required]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public CatalogTypes $type;
}
