<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveButtonsActionContent\Buttons;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveButtonsActionContent extends DTO
{
    #[Required, Length(min: 1, max: 3)]
    public Buttons $buttons;
}
