<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ProductItem extends DTO
{
    #[Required, Length(min: 1)]
    public string $currency;

    #[Required]
    public float $itemPrice;

    #[Required, Length(min: 1)]
    public string $productRetailerId;

    #[Required, Format('int32'), Range(min: 1)]
    public int $quantity;
}
