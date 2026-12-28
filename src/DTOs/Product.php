<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Product extends DTO
{
    public string $currency;

    public float $itemPrice;

    public string $productRetailerId;

    #[Format('int32')]
    public int $quantity;
}
