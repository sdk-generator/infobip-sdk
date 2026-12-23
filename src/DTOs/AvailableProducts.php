<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AvailableProductsProducts;
use \SDKRuntime\Models\DTO;

final class AvailableProducts extends DTO
{
    public AvailableProductsProducts $products;
}
