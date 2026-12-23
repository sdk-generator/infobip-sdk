<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotOutboundContentType;
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class ViberBotOutboundFileContent extends DTO
{
    public ViberBotOutboundContentType $type;

    #[Length(min: 0, max: 256)]
    public string $fileName;

    public ViberBotKeyboard $keyboard;

    public ViberBotSenderDisplayInfo $senderDisplayInfo;

    #[Format('int32'), Range(max: 52428800)]
    public int $size;

    public string $url;
}
