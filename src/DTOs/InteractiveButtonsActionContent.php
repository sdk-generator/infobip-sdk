<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveButtonsActionContentButtons;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveButtonsActionContent extends DTO
{
    #[Required, Items(min: 1, max: 3)]
    public InteractiveButtonsActionContentButtons $buttons;
}
