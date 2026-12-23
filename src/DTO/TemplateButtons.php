<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\TemplateButtonsItems;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class TemplateButtons extends DTO
{
    #[Required, Items(min: 1, max: 3)]
    public TemplateButtonsItems $items;
}
