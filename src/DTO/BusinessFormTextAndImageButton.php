<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RichContentFreeFormButtonType;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class BusinessFormTextAndImageButton extends DTO
{
    #[Required]
    public RichContentFreeFormButtonType $type;

    #[Format('int32'), Range(max: 99999999)]
    public int $businessFormId;

    #[Length(min: 1, max: 14)]
    public string $name;
}
