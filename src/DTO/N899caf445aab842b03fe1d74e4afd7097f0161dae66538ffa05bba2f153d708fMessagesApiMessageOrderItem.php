<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"quantity":{"exclusiveMinimum":0}}}')]
final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageOrderItem extends DTO
{
    #[Required, Range(min: 0)]
    public float $amount;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageOrderImporter $importer;

    #[Required, Length(min: 1)]
    public string $name;

    #[Format('int32'), Range(min: 0)]
    public int $quantity;

    public string $retailerId;

    #[Range(min: 0)]
    public float $saleAmount;
}
