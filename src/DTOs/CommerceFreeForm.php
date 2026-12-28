<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class CommerceFreeForm extends DTO
{
    #[Format('int32'), Range(min: 0, max: 999999)]
    public int $discountFixed;

    #[Format('int32'), Range(min: 0, max: 99999999)]
    public int $discountPrice;

    #[Format('int32'), Range(min: 0, max: 100)]
    public int $discountRate;

    #[Required, Format('int32'), Range(min: 0, max: 99999999)]
    public int $regularPrice;

    #[Required, Length(min: 1, max: 30)]
    public string $title;
}
