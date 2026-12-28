<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class LogViberBotOutboundContent extends DTO
{
    public string $bulkId;

    public string $campaignReferenceId;

    #[Discriminator('type', ['CAROUSEL' => ViberBotOutboundCarouselContent::class, 'CONTACT' => ViberBotOutboundContactContent::class, 'FILE' => ViberBotOutboundFileContent::class, 'IMAGE' => ViberBotOutboundImageContent::class, 'LOCATION' => ViberBotOutboundLocationContent::class, 'STICKER' => ViberBotOutboundStickerContent::class, 'TEXT' => ViberBotOutboundTextContent::class, 'URL' => ViberBotOutboundUrlContent::class, 'VIDEO' => ViberBotOutboundVideoContent::class])]
    public ViberBotOutboundCarouselContent|ViberBotOutboundContactContent|ViberBotOutboundFileContent|ViberBotOutboundImageContent|ViberBotOutboundLocationContent|ViberBotOutboundStickerContent|ViberBotOutboundTextContent|ViberBotOutboundUrlContent|ViberBotOutboundVideoContent $content;

    public string $destination;

    public string $doneAt;

    public MessageError $error;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Platform $platform;

    public MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public MessageStatus $status;
}
