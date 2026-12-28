<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotButton extends DTO
{
    #[Required]
    public ViberBotButtonAction $action;

    public ViberBotButtonBackground $background;

    #[Format('int32'), Range(min: 1, max: 6)]
    public int $columns;

    public ViberBotButtonMedia $media;

    #[Format('int32'), Range(min: 1)]
    public int $rows;

    public ViberBotButtonText $text;
}
