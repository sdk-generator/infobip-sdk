<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AvailableProductsProducts;
use \SDKRuntime\Models\DTO;

final class AvailableProducts extends DTO
{
    public AvailableProductsProducts $products;
}
