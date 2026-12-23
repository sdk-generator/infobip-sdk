<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogTypes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogDto extends DTO
{
    #[Required]
    public string $description;

    #[Required]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogTypes $type;
}
