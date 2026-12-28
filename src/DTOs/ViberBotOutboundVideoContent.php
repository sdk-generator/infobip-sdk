<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotOutboundContentType;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotOutboundVideoContent extends DTO
{
    public ViberBotOutboundContentType $type;

    #[Format('int32'), Range(max: 180)]
    public int $duration;

    public ViberBotKeyboard $keyboard;

    public ViberBotSenderDisplayInfo $senderDisplayInfo;

    #[Required, Format('int32'), Range(max: 27262976)]
    public int $size;

    #[Length(min: 0, max: 768)]
    public string $text;

    public string $thumbnailUrl;

    #[Required]
    public string $url;
}
