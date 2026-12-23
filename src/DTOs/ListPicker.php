<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ListPickerSections;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ListPicker extends DTO
{
    #[Required, Items(min: 1)]
    public ListPickerSections $sections;
}
