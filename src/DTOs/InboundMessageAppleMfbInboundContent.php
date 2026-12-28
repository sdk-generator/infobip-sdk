<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundMessageAppleMfbInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['APPLE_PAY_RESPONSE' => AppleMfbInboundPayResponseContent::class, 'AUTHENTICATION_RESPONSE' => AppleMfbInboundAuthContent::class, 'CLOSE_CONVERSATION' => AppleMfbInboundCloseConversationContent::class, 'CUSTOM_INTERACTIVE_RESPONSE' => AppleMfbInboundCustomInteractiveContent::class, 'FORM_RESPONSE' => AppleMfbInboundFormContent::class, 'INVITATION_RESPONSE' => AppleMfbInboundInvitationContent::class, 'LIST_PICKER_RESPONSE' => AppleMfbInboundListPickerContent::class, 'QUICK_REPLY' => AppleMfbInboundQuickReplyContent::class, 'ROADSIDE_ASSISTANCE' => AppleMfbInboundRoadsideAssistanceContent::class, 'TEXT' => AppleMfbInboundTextContent::class, 'TIME_PICKER_RESPONSE' => AppleMfbInboundTimePickerContent::class, 'TYPING_INDICATOR' => AppleMfbInboundTypingIndicatorContent::class]), Required]
    public AppleMfbInboundAuthContent|AppleMfbInboundCloseConversationContent|AppleMfbInboundCustomInteractiveContent|AppleMfbInboundFormContent|AppleMfbInboundInvitationContent|AppleMfbInboundListPickerContent|AppleMfbInboundPayResponseContent|AppleMfbInboundQuickReplyContent|AppleMfbInboundRoadsideAssistanceContent|AppleMfbInboundTextContent|AppleMfbInboundTimePickerContent|AppleMfbInboundTypingIndicatorContent $message;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    #[Required]
    public MessagePrice $price;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $to;
}
