<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundTimestampedContent extends DTO
{
    #[Discriminator('type', ['AI_AGENT_REPLY' => LiveChatOutboundAiAgentResponseContent::class, 'AUDIO' => LiveChatOutboundAudioContent::class, 'CALL' => LiveChatOutboundCallContent::class, 'CAROUSEL' => LiveChatOutboundCarouselContent::class, 'CUSTOM_DATA' => LiveChatOutboundCustomDataContent::class, 'DOCUMENT' => LiveChatOutboundDocumentWithCaptionContent::class, 'IMAGE' => LiveChatOutboundImageWithCaptionContent::class, 'LIVE_CHAT_BUTTON' => LiveChatOutboundButtonContent::class, 'QUICK_REPLY' => LiveChatOutboundQuickReplyContent::class, 'SURVEY_REQUEST' => LiveChatOutboundSurveyRequestContent::class, 'TEXT' => LiveChatOutboundTextContent::class, 'VIDEO' => LiveChatOutboundVideoWithCaptionContent::class]), Required]
    public LiveChatOutboundAiAgentResponseContent|LiveChatOutboundAudioContent|LiveChatOutboundButtonContent|LiveChatOutboundCallContent|LiveChatOutboundCarouselContent|LiveChatOutboundCustomDataContent|LiveChatOutboundDocumentWithCaptionContent|LiveChatOutboundImageWithCaptionContent|LiveChatOutboundQuickReplyContent|LiveChatOutboundSurveyRequestContent|LiveChatOutboundTextContent|LiveChatOutboundVideoWithCaptionContent $content;

    #[Required]
    public int $momentMillis;
}
