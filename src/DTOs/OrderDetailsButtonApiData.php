<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Type26, Variant};
use \SDKRuntime\Models\DTO;

final class OrderDetailsButtonApiData extends DTO
{
    public Type26 $type;

    public Variant $variant;
}
