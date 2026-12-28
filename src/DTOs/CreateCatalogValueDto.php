<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateCatalogValueDto extends DTO
{
    public string $fieldId;

    public string $fieldName;

    #[Required]
    public string $value;
}
