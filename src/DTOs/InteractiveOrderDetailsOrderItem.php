<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"quantity":{"exclusiveMinimum":0}}}')]
final class InteractiveOrderDetailsOrderItem extends DTO
{
    #[Required]
    public InteractiveOrderDetailsAmount $amount;

    public InteractiveOrderDetailsImporterAddress $importerAddress;

    public string $importerName;

    #[Required, Length(min: 1, max: 60)]
    public string $name;

    public string $originCountry;

    #[Required, Format('int32'), Range(min: 0)]
    public int $quantity;

    #[Required, Length(min: 1)]
    public string $retailerId;

    public InteractiveOrderDetailsAmount $saleAmount;
}
