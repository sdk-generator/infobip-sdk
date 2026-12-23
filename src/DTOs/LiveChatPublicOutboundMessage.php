<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class LiveChatPublicOutboundMessage extends DTO
{
    public stdClass $channel;

    #[Discriminator('type', ['AUDIO' => LiveChatAudioMessageContent::class, 'BUTTON' => LiveChatButtonMessageContent::class, 'CAROUSEL' => LiveChatCarouselMessageContent::class, 'DOCUMENT' => LiveChatDocumentMessageContent::class, 'IMAGE' => LiveChatImageMessageContent::class, 'TEXT' => LiveChatTextMessageContent::class, 'VIDEO' => LiveChatVideoMessageContent::class])]
    public LiveChatAudioMessageContent|LiveChatButtonMessageContent|LiveChatCarouselMessageContent|LiveChatDocumentMessageContent|LiveChatImageMessageContent|LiveChatTextMessageContent|LiveChatVideoMessageContent $content;
}
