<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\Identity;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundMessagePushko extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Required]
    public WhatsAppInboundContactProfile $contact;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $from;

    public Identity $identity;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['AUDIO' => WhatsAppInboundAudioContent::class, 'BUTTON' => WhatsAppInboundQuickReplyContent::class, 'CONTACT' => WhatsAppInboundContactsContent::class, 'DOCUMENT' => WhatsAppInboundDocumentContent::class, 'IMAGE' => WhatsAppInboundImageContent::class, 'INFECTED_CONTENT' => WhatsAppInboundInfectedContent::class, 'INTERACTIVE_BUTTON_REPLY' => WhatsAppInboundButtonReplyContent::class, 'INTERACTIVE_CALL_PERMISSION_REPLY' => WhatsAppInboundCallPermissionReplyContent::class, 'INTERACTIVE_FLOW_REPLY' => WhatsAppInboundFlowReplyContent::class, 'INTERACTIVE_IN_THREAD_AUTHENTICATION_REPLY' => WhatsAppInboundInThreadAuthenticationReplyContent::class, 'INTERACTIVE_LIST_REPLY' => WhatsAppInboundListReplyContent::class, 'INTERACTIVE_PAYMENT_CONFIRMATION' => WhatsAppInboundPaymentConfirmationContent::class, 'LOCATION' => WhatsAppInboundLocationContent::class, 'ORDER' => WhatsAppInboundOrderContent::class, 'REACTION' => WhatsAppInboundReactionContent::class, 'STICKER' => WhatsAppInboundStickerContent::class, 'TEXT' => WhatsAppInboundTextContent::class, 'UNSUPPORTED' => WhatsAppInboundUnsupportedContent::class, 'VIDEO' => WhatsAppInboundVideoContent::class, 'VOICE' => WhatsAppInboundVoiceContent::class]), Required]
    public WhatsAppInboundAudioContent|WhatsAppInboundButtonReplyContent|WhatsAppInboundCallPermissionReplyContent|WhatsAppInboundContactsContent|WhatsAppInboundDocumentContent|WhatsAppInboundFlowReplyContent|WhatsAppInboundImageContent|WhatsAppInboundInThreadAuthenticationReplyContent|WhatsAppInboundInfectedContent|WhatsAppInboundListReplyContent|WhatsAppInboundLocationContent|WhatsAppInboundOrderContent|WhatsAppInboundPaymentConfirmationContent|WhatsAppInboundQuickReplyContent|WhatsAppInboundReactionContent|WhatsAppInboundStickerContent|WhatsAppInboundTextContent|WhatsAppInboundUnsupportedContent|WhatsAppInboundVideoContent|WhatsAppInboundVoiceContent $message;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    #[Required]
    public MessagePrice $price;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $to;
}
