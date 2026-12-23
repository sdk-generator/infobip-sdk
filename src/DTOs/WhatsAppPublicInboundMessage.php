<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class WhatsAppPublicInboundMessage extends DTO
{
    public stdClass $channel;

    #[Discriminator('type', ['AUDIO' => WhatsAppAudioInboundMessageContent::class, 'BUTTON_REPLY' => WhatsAppButtonReplyInboundMessageContent::class, 'CALL_REPLY' => WhatsAppCallReplyInboundMessageContent::class, 'CONTACT' => WhatsAppContactInboundMessageContent::class, 'DOCUMENT' => WhatsAppDocumentInboundMessageContent::class, 'FLOW_REPLY' => WhatsAppFlowReplyInboundMessageContent::class, 'IMAGE' => WhatsAppImageInboundMessageContent::class, 'LIST_REPLY' => WhatsAppListReplyInboundMessageContent::class, 'LOCATION' => WhatsAppLocationInboundMessageContent::class, 'ORDER' => WhatsAppOrderInboundMessageContent::class, 'QUICK_REPLY' => WhatsAppQuickReplyInboundMessageContent::class, 'TEXT' => WhatsAppTextInboundMessageContent::class, 'VIDEO' => WhatsAppVideoInboundMessageContent::class, 'VOICE' => WhatsAppVoiceInboundMessageContent::class])]
    public WhatsAppAudioInboundMessageContent|WhatsAppButtonReplyInboundMessageContent|WhatsAppCallReplyInboundMessageContent|WhatsAppContactInboundMessageContent|WhatsAppDocumentInboundMessageContent|WhatsAppFlowReplyInboundMessageContent|WhatsAppImageInboundMessageContent|WhatsAppListReplyInboundMessageContent|WhatsAppLocationInboundMessageContent|WhatsAppOrderInboundMessageContent|WhatsAppQuickReplyInboundMessageContent|WhatsAppTextInboundMessageContent|WhatsAppVideoInboundMessageContent|WhatsAppVoiceInboundMessageContent $content;
}
