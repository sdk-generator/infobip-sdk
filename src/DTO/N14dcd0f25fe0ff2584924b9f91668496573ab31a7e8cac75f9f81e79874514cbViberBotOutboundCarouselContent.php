<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOutboundContentType;
use \SDKRuntime\Attributes\{Format, Pattern, Range};
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOutboundCarouselContent extends DTO
{
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOutboundContentType $type;

    #[Pattern('^[#]([A-Fa-f0-9]{6})$')]
    public string $backgroundColor;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotButtonGrid $buttonGrid;

    #[Format('int32'), Range(min: 20, max: 100)]
    public int $heightScale;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotKeyboard $keyboard;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotSenderDisplayInfo $senderDisplayInfo;
}
