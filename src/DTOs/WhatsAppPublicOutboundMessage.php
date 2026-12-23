<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class WhatsAppPublicOutboundMessage extends DTO
{
    public stdClass $channel;

    #[Discriminator('type', ['AUDIO' => WhatsAppAudioMessageContent::class, 'BUTTON' => WhatsAppButtonMessageContent::class, 'CAROUSEL' => WhatsAppCarouselMessageContent::class, 'DOCUMENT' => WhatsAppDocumentMessageContent::class, 'IMAGE' => WhatsAppImageMessageContent::class, 'LIST' => WhatsAppListMessageContent::class, 'LOCATION' => WhatsAppLocationMessageContent::class, 'LOCATION_REQUEST' => WhatsAppLocationRequestMessageContent::class, 'STICKER' => WhatsAppStickerMessageContent::class, 'TEXT' => WhatsAppTextMessageContent::class, 'URL_BUTTON' => WhatsAppUrlButtonMessageContent::class, 'VIDEO' => WhatsAppVideoMessageContent::class])]
    public WhatsAppAudioMessageContent|WhatsAppButtonMessageContent|WhatsAppCarouselMessageContent|WhatsAppDocumentMessageContent|WhatsAppImageMessageContent|WhatsAppListMessageContent|WhatsAppLocationMessageContent|WhatsAppLocationRequestMessageContent|WhatsAppStickerMessageContent|WhatsAppTextMessageContent|WhatsAppUrlButtonMessageContent|WhatsAppVideoMessageContent $content;
}
