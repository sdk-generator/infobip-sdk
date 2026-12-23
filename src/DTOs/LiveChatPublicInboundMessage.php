<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class LiveChatPublicInboundMessage extends DTO
{
    public stdClass $channel;

    #[Discriminator('type', ['AUDIO' => LiveChatAudioInboundMessageContent::class, 'BUNDLE' => LiveChatBundleInboundMessageContent::class, 'BUTTON_REPLY' => LiveChatButtonReplyInboundMessageContent::class, 'DOCUMENT' => LiveChatDocumentInboundMessageContent::class, 'IMAGE' => LiveChatImageInboundMessageContent::class, 'TEXT' => LiveChatTextInboundMessageContent::class, 'VIDEO' => LiveChatVideoInboundMessageContent::class])]
    public LiveChatAudioInboundMessageContent|LiveChatBundleInboundMessageContent|LiveChatButtonReplyInboundMessageContent|LiveChatDocumentInboundMessageContent|LiveChatImageInboundMessageContent|LiveChatTextInboundMessageContent|LiveChatVideoInboundMessageContent $content;
}
