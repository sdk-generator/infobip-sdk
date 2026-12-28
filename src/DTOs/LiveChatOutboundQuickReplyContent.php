<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundQuickReplyContent extends DTO
{
    public LiveChatOutboundContentType $type;

    public string $reply;

    #[Discriminator('type', ['AI_AGENT_REPLY' => LiveChatOutboundAiAgentResponseContent::class, 'AUDIO' => LiveChatOutboundAudioContent::class, 'CALL' => LiveChatOutboundCallContent::class, 'CAROUSEL' => LiveChatOutboundCarouselContent::class, 'CUSTOM_DATA' => LiveChatOutboundCustomDataContent::class, 'DOCUMENT' => LiveChatOutboundDocumentWithCaptionContent::class, 'IMAGE' => LiveChatOutboundImageWithCaptionContent::class, 'LIVE_CHAT_BUTTON' => LiveChatOutboundButtonContent::class, 'QUICK_REPLY' => LiveChatOutboundQuickReplyContent::class, 'SURVEY_REQUEST' => LiveChatOutboundSurveyRequestContent::class, 'TEXT' => LiveChatOutboundTextContent::class, 'VIDEO' => LiveChatOutboundVideoWithCaptionContent::class]), Required]
    public LiveChatOutboundAiAgentResponseContent|LiveChatOutboundAudioContent|LiveChatOutboundButtonContent|LiveChatOutboundCallContent|LiveChatOutboundCarouselContent|LiveChatOutboundCustomDataContent|LiveChatOutboundDocumentWithCaptionContent|LiveChatOutboundImageWithCaptionContent|LiveChatOutboundQuickReplyContent|LiveChatOutboundSurveyRequestContent|LiveChatOutboundTextContent|LiveChatOutboundVideoWithCaptionContent $source;

    #[Required]
    public Strings $suggestedReplies;
}
