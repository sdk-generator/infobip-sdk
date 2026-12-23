<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDataType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDto extends DTO
{
    #[Required]
    public E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogFieldDataType $dataType;

    #[Required]
    public string $id;

    #[Required]
    public bool $isPredefined;

    #[Required]
    public string $name;
}
