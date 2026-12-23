<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageContentButtons;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageContent extends DTO
{
    #[Discriminator('type', ['AUTHENTICATION_REQUEST' => MessagesApiMessageAuthenticationRequestBody::class, 'CAROUSEL' => MessagesApiMessageCarouselBody::class, 'CONTACT' => MessagesApiMessageContactBody::class, 'DOCUMENT' => MessagesApiMessageDocumentBody::class, 'FLOW' => MessagesApiMessageFlowBody::class, 'FORM' => MessagesApiMessageFormBody::class, 'IMAGE' => MessagesApiMessageImageBody::class, 'LIST' => MessagesApiMessageListBody::class, 'LOCATION' => MessagesApiMessageLocationBody::class, 'MIXED' => MessagesApiMessageMixedBody::class, 'ORDER_REQUEST' => MessagesApiMessageOrderRequestBody::class, 'ORDER_STATUS' => MessagesApiMessageOrderStatusBody::class, 'PRODUCT' => MessagesApiMessageProductBody::class, 'RICH_LINK' => MessagesApiMessageRichLinkBody::class, 'STICKER' => MessagesApiMessageStickerBody::class, 'TEXT' => MessagesApiMessageTextBody::class, 'TIME_PICKER' => MessagesApiMessageTimePickerBody::class, 'VIDEO' => MessagesApiMessageVideoBody::class]), Required]
    public MessagesApiMessageAuthenticationRequestBody|MessagesApiMessageCarouselBody|MessagesApiMessageContactBody|MessagesApiMessageDocumentBody|MessagesApiMessageFlowBody|MessagesApiMessageFormBody|MessagesApiMessageImageBody|MessagesApiMessageListBody|MessagesApiMessageLocationBody|MessagesApiMessageMixedBody|MessagesApiMessageOrderRequestBody|MessagesApiMessageOrderStatusBody|MessagesApiMessageProductBody|MessagesApiMessageRichLinkBody|MessagesApiMessageStickerBody|MessagesApiMessageTextBody|MessagesApiMessageTimePickerBody|MessagesApiMessageVideoBody $body;

    public MessagesApiMessageContentButtons $buttons;

    public MessagesApiMessageConfirmationBody $confirmationBody;

    public MessagesApiMessageFooter $footer;

    #[Discriminator('type', ['TEXT' => MessagesApiMessageTextHeader::class])]
    public MessagesApiMessageTextHeader $header;

    public MessagesApiMessageSenderDisplayInfo $senderDisplayInfo;
}
