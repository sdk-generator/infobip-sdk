<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotButtonGridButtons;
use \SDKRuntime\Attributes\{Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotButtonGrid extends DTO
{
    #[Required, Items(min: 1, max: 2147483647)]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotButtonGridButtons $buttons;

    #[Format('int32'), Range(min: 1, max: 6)]
    public int $buttonsGroupColumns;

    #[Format('int32'), Range(min: 1)]
    public int $buttonsGroupRows;
}
