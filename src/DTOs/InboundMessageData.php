<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\{ContactName, Price};
use \SDKRuntime\Attributes\{Discriminator, RequestOnly};
use \SDKRuntime\Models\DTO;

final class InboundMessageData extends DTO
{
    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public Price $price;

    #[RequestOnly]
    public string $receivedAt;

    #[RequestOnly]
    public string $to;

    #[RequestOnly]
    public ContactName $contact;

    #[Discriminator('type', ['AUDIO' => InboundAudioMessage::class, 'BUTTON' => QuickReplyContent::class, 'CONTACT' => InboundContactMessage::class, 'DOCUMENT' => InboundDocumentMessage::class, 'IMAGE' => InboundImageMessage::class, 'INTERACTIVE_BUTTON_REPLY' => ButtonReplyContent::class, 'INTERACTIVE_LIST_REPLY' => ListReplyContent::class, 'INTERACTIVE_PAYMENT_CONFIRMATION' => PaymentConfirmationContent::class, 'LOCATION' => InboundLocationMessage::class, 'ORDER' => OrderContent::class, 'STICKER' => InboundStickerMessage::class, 'TEXT' => InboundTextMessage::class, 'VIDEO' => InboundVideoMessage::class, 'VOICE' => InboundVoiceMessage::class])]
    public ButtonReplyContent|InboundAudioMessage|InboundContactMessage|InboundDocumentMessage|InboundImageMessage|InboundLocationMessage|InboundStickerMessage|InboundTextMessage|InboundVideoMessage|InboundVoiceMessage|ListReplyContent|OrderContent|PaymentConfirmationContent|QuickReplyContent $message;
}
