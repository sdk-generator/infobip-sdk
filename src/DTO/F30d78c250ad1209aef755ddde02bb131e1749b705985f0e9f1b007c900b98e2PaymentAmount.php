<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"offset":{"exclusiveMinimum":0},"value":{"exclusiveMinimum":0}}}')]
final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2PaymentAmount extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $offset;

    #[Required, Format('int32'), Range(min: 0)]
    public int $value;
}
