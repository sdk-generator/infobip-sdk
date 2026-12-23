<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"quantity":{"exclusiveMinimum":0}}}')]
final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderDetailsOrderItem extends DTO
{
    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderDetailsAmount $amount;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderDetailsImporterAddress $importerAddress;

    public string $importerName;

    #[Required, Length(min: 1, max: 60)]
    public string $name;

    public string $originCountry;

    #[Required, Format('int32'), Range(min: 0)]
    public int $quantity;

    #[Required, Length(min: 1)]
    public string $retailerId;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderDetailsAmount $saleAmount;
}
