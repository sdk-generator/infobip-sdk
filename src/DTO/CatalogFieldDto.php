<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CatalogFieldDataType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CatalogFieldDto extends DTO
{
    #[Required]
    public CatalogFieldDataType $dataType;

    #[Required]
    public string $id;

    #[Required]
    public bool $isPredefined;

    #[Required]
    public string $name;
}
