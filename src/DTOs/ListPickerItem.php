<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ListPickerItem extends DTO
{
    #[Required, Length(min: 1)]
    public string $identifier;

    public string $imageIdentifier;

    #[Format('int32'), Range(min: 0)]
    public int $order;

    #[Length(min: 0, max: 200)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 200)]
    public string $title;
}
