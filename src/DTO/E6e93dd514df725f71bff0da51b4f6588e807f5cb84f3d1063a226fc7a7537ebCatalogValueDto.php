<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class E6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537ebCatalogValueDto extends DTO
{
    #[Required]
    public string $fieldId;

    #[Required]
    public string $fieldName;

    #[Required]
    public string $value;
}
