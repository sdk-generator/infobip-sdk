<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateCatalogButtonContent extends DTO
{
    #[Required]
    public string $type;

    #[Length(min: 0, max: 3000)]
    public string $thumbnailProductRetailerId;
}
