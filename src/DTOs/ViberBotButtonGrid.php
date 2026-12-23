<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberBotButtonGridButtons;
use \SDKRuntime\Attributes\{Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotButtonGrid extends DTO
{
    #[Required, Items(min: 1, max: 2147483647)]
    public ViberBotButtonGridButtons $buttons;

    #[Format('int32'), Range(min: 1, max: 6)]
    public int $buttonsGroupColumns;

    #[Format('int32'), Range(min: 1)]
    public int $buttonsGroupRows;
}
