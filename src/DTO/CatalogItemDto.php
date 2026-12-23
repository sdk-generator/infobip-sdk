<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CatalogItemDtoValues;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CatalogItemDto extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public CatalogItemDtoValues $values;
}
