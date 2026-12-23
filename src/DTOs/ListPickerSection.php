<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ListPickerSectionItems;
use \SDKRuntime\Attributes\{Format, Items, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ListPickerSection extends DTO
{
    #[Required, Items(min: 1)]
    public ListPickerSectionItems $items;

    public bool $multipleSelection;

    #[Format('int32'), Range(min: 0)]
    public int $order;

    #[Required, Length(min: 0, max: 200)]
    public string $title;
}
