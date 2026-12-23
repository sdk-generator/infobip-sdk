<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOutboundContentType;
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOutboundVideoContent extends DTO
{
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOutboundContentType $type;

    #[Format('int32'), Range(max: 180)]
    public int $duration;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotKeyboard $keyboard;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotSenderDisplayInfo $senderDisplayInfo;

    #[Format('int32'), Range(max: 27262976)]
    public int $size;

    #[Length(min: 0, max: 768)]
    public string $text;

    public string $thumbnailUrl;

    public string $url;
}
