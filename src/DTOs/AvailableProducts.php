<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AvailableProductArray;
use \SDKRuntime\Models\DTO;

final class AvailableProducts extends DTO
{
    public AvailableProductArray $products;
}
