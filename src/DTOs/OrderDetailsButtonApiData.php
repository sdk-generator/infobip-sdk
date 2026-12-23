<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{OrderDetailsButtonApiDataType, OrderDetailsButtonApiDataVariant};
use \SDKRuntime\Models\DTO;

final class OrderDetailsButtonApiData extends DTO
{
    public OrderDetailsButtonApiDataType $type;

    public OrderDetailsButtonApiDataVariant $variant;
}
