<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CatalogValueDtoArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CatalogItemDto extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public CatalogValueDtoArray $values;
}
