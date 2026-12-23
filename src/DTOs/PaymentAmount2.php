<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"offset":{"exclusiveMinimum":0},"value":{"exclusiveMinimum":0}}}')]
final class PaymentAmount2 extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $offset;

    #[Required, Format('int32'), Range(min: 0)]
    public int $value;
}
