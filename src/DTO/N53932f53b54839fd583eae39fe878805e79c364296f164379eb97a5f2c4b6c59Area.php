<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Area extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $height;

    #[Required, Format('int32'), Range(min: 0)]
    public int $width;

    #[Required, Format('int32'), Range(min: 0)]
    public int $x;

    #[Required, Format('int32'), Range(min: 0)]
    public int $y;
}
