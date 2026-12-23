<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99ProductItem extends DTO
{
    #[Required, Length(min: 0)]
    public string $currency;

    #[Required]
    public float $itemPrice;

    #[Required, Length(min: 0)]
    public string $productRetailerId;

    #[Required, Range(min: 1)]
    public int $quantity;
}
