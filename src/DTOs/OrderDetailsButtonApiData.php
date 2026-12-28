<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{CatalogButtonApiDataType, OrderDetailsButtonApiDataVariant};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderDetailsButtonApiData extends DTO
{
    #[Required]
    public CatalogButtonApiDataType $type;

    #[Required]
    public OrderDetailsButtonApiDataVariant $variant;
}
