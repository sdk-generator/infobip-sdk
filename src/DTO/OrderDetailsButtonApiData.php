<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Type18, Variant};
use \SDKRuntime\Models\DTO;

final class OrderDetailsButtonApiData extends DTO
{
    public Type18 $type;

    public Variant $variant;
}
