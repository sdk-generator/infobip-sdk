<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberBotInboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotInboundMessageContent extends DTO
{
    public ViberBotInboundContentType $type;

    public string $chatHostname;

    #[Discriminator('type', ['CONTACT' => ViberBotContactNestedInboundMessage::class, 'FILE' => ViberBotFileNestedInboundMessage::class, 'IMAGE' => ViberBotImageNestedInboundMessage::class, 'LOCATION' => ViberBotLocationNestedInboundMessage::class, 'STICKER' => ViberBotStickerNestedInboundMessage::class, 'TEXT' => ViberBotTextNestedInboundMessage::class, 'VIDEO' => ViberBotVideoNestedInboundMessage::class])]
    public ViberBotContactNestedInboundMessage|ViberBotFileNestedInboundMessage|ViberBotImageNestedInboundMessage|ViberBotLocationNestedInboundMessage|ViberBotStickerNestedInboundMessage|ViberBotTextNestedInboundMessage|ViberBotVideoNestedInboundMessage $message;

    #[Required]
    public string $messageToken;

    public ViberBotUser $sender;

    public bool $silent;

    #[Required]
    public int $timestamp;
}
