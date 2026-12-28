<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ViberBotButtonArray;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotButtonGrid extends DTO
{
    #[Required, Length(min: 1, max: 2147483647)]
    public ViberBotButtonArray $buttons;

    #[Format('int32'), Range(min: 1, max: 6)]
    public int $buttonsGroupColumns;

    #[Format('int32'), Range(min: 1)]
    public int $buttonsGroupRows;
}
