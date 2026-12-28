<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CatalogValueDto extends DTO
{
    #[Required]
    public string $fieldId;

    #[Required]
    public string $fieldName;

    #[Required]
    public string $value;
}
