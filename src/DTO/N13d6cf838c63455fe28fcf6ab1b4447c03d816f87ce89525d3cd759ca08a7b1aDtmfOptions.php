<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aDtmfOptions extends DTO
{
    public StringMap $mappedValues;

    #[Format('int32'), Range(min: 1, max: 64)]
    public int $maxInputLength;
}
