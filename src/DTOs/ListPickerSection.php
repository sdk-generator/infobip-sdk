<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ListPickerItemArray;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ListPickerSection extends DTO
{
    #[Required, Length(min: 1)]
    public ListPickerItemArray $items;

    public bool $multipleSelection;

    #[Format('int32'), Range(min: 0)]
    public int $order;

    #[Required, Length(min: 0, max: 200)]
    public string $title;
}
