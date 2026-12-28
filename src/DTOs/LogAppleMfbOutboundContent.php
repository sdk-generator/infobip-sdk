<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class LogAppleMfbOutboundContent extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Discriminator('type', ['APP_CLIP' => AppleMfbOutboundAppClipContent::class, 'AUTHENTICATION_REQUEST' => AppleMfbOutboundAuthRequestContent::class, 'DOCUMENT' => AppleMfbOutboundDocumentContent::class, 'FORM' => AppleMfbOutboundFormContent::class, 'IMAGE' => AppleMfbOutboundImageContent::class, 'IMESSAGE_APP' => AppleMfbOutboundCustomInteractiveContent::class, 'INVITATION' => AppleMfbOutboundInvitationContent::class, 'LIST_PICKER' => AppleMfbOutboundListPickerContent::class, 'MEDIA' => AppleMfbOutboundMediaContent::class, 'PAY_REQUEST' => AppleMfbOutboundPayRequestContent::class, 'QUICK_REPLY' => AppleMfbOutboundQuickReplyContent::class, 'RICH_LINK' => AppleMfbOutboundRichLinkContent::class, 'TEXT' => AppleMfbOutboundTextContent::class, 'TIME_PICKER' => AppleMfbOutboundTimePickerContent::class, 'TYPING_INDICATOR' => AppleMfbOutboundTypingIndicatorContent::class, 'VIDEO' => AppleMfbOutboundVideoContent::class])]
    public AppleMfbOutboundAppClipContent|AppleMfbOutboundAuthRequestContent|AppleMfbOutboundCustomInteractiveContent|AppleMfbOutboundDocumentContent|AppleMfbOutboundFormContent|AppleMfbOutboundImageContent|AppleMfbOutboundInvitationContent|AppleMfbOutboundListPickerContent|AppleMfbOutboundMediaContent|AppleMfbOutboundPayRequestContent|AppleMfbOutboundQuickReplyContent|AppleMfbOutboundRichLinkContent|AppleMfbOutboundTextContent|AppleMfbOutboundTimePickerContent|AppleMfbOutboundTypingIndicatorContent|AppleMfbOutboundVideoContent $content;

    public string $destination;

    public string $doneAt;

    public MessageError $error;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Platform $platform;

    public MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public MessageStatus $status;
}
