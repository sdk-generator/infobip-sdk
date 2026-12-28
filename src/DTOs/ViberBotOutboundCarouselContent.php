<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotOutboundContentType;
use \SDKRuntime\Attributes\{Format, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotOutboundCarouselContent extends DTO
{
    public ViberBotOutboundContentType $type;

    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $backgroundColor;

    #[Required]
    public ViberBotButtonGrid $buttonGrid;

    #[Format('int32'), Range(min: 20, max: 100)]
    public int $heightScale;

    public ViberBotKeyboard $keyboard;

    public ViberBotSenderDisplayInfo $senderDisplayInfo;
}
