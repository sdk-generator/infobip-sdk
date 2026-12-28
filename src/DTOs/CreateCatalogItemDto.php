<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateCatalogValueDtoArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateCatalogItemDto extends DTO
{
    #[Required]
    public CreateCatalogValueDtoArray $values;
}
