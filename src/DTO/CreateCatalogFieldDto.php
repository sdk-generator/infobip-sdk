<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CatalogFieldDataType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateCatalogFieldDto extends DTO
{
    #[Required]
    public CatalogFieldDataType $dataType;

    public string $id;

    #[Required]
    public string $name;
}
