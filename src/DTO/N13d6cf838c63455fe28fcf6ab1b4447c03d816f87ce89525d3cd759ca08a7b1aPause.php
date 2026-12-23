<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"pause":{"exclusiveMinimum":0}}}')]
final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aPause extends DTO
{
    #[Format('int32')]
    public int $actionId;

    #[Required, Range(min: 0, max: 5)]
    public float $pause;
}
