<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class DtmfOptions extends DTO
{
    public StringMap $mappedValues;

    #[Format('int32'), Range(min: 1, max: 64)]
    public int $maxInputLength;
}
