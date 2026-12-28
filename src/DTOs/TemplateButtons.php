<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ButtonItemArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateButtons extends DTO
{
    #[Required, Length(min: 1, max: 3)]
    public ButtonItemArray $items;
}
