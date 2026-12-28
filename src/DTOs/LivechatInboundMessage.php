<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class LivechatInboundMessage extends DTO
{
    public string $callbackData;

    public string $currentLanguage;

    #[Required]
    public string $from;

    #[Required]
    public string $integrationType;

    #[Discriminator('type', ['AUDIO' => LiveChatInboundAudioContent::class, 'BUNDLE' => LiveChatInboundBundleContent::class, 'BUTTON_RESPONSE' => LiveChatInboundButtonResponseContent::class, 'CALL' => LiveChatInboundCallContent::class, 'CUSTOM_DATA' => LiveChatInboundCustomDataContent::class, 'DOCUMENT' => LiveChatInboundDocumentContent::class, 'IMAGE' => LiveChatInboundImageContent::class, 'SURVEY_RESPONSE' => LiveChatInboundSurveyResponseContent::class, 'TEXT' => LiveChatInboundTextContent::class, 'VIDEO' => LiveChatInboundVideoContent::class]), Required]
    public LiveChatInboundAudioContent|LiveChatInboundBundleContent|LiveChatInboundButtonResponseContent|LiveChatInboundCallContent|LiveChatInboundCustomDataContent|LiveChatInboundDocumentContent|LiveChatInboundImageContent|LiveChatInboundSurveyResponseContent|LiveChatInboundTextContent|LiveChatInboundVideoContent $message;

    #[Required]
    public string $messageId;

    #[Required]
    public MessagePrice $price;

    #[Required]
    public string $receivedAt;

    public string $threadId;

    #[Required]
    public string $to;

    public LiveChatInboundUserData $userData;
}
