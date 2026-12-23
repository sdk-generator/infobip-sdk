<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LiveChatInboundBundleContentOutboundMessages;
use \InfobipSDK\Enums\LiveChatInboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Items};
use \SDKRuntime\Models\DTO;

final class LiveChatInboundBundleContent extends DTO
{
    public LiveChatInboundContentType $type;

    #[Discriminator('type', ['AUDIO' => LiveChatInboundAudioContent::class, 'BUNDLE' => LiveChatInboundBundleContent::class, 'BUTTON_RESPONSE' => LiveChatInboundButtonResponseContent::class, 'CALL' => LiveChatInboundCallContent::class, 'CUSTOM_DATA' => LiveChatInboundCustomDataContent::class, 'DOCUMENT' => LiveChatInboundDocumentContent::class, 'IMAGE' => LiveChatInboundImageContent::class, 'SURVEY_RESPONSE' => LiveChatInboundSurveyResponseContent::class, 'TEXT' => LiveChatInboundTextContent::class, 'VIDEO' => LiveChatInboundVideoContent::class])]
    public LiveChatInboundAudioContent|LiveChatInboundBundleContent|LiveChatInboundButtonResponseContent|LiveChatInboundCallContent|LiveChatInboundCustomDataContent|LiveChatInboundDocumentContent|LiveChatInboundImageContent|LiveChatInboundSurveyResponseContent|LiveChatInboundTextContent|LiveChatInboundVideoContent $inboundMessage;

    #[Items(min: 1)]
    public LiveChatInboundBundleContentOutboundMessages $outboundMessages;
}
