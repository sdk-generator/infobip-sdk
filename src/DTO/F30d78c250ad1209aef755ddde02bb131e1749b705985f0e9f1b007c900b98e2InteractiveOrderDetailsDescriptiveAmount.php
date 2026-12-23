<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderDetailsDescriptiveAmount extends DTO
{
    #[Length(min: 0, max: 60)]
    public string $description;

    #[Required, Format('int32'), Range(min: 0)]
    public int $value;
}
