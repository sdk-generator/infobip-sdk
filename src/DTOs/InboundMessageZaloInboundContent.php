<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundMessageZaloInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['AUDIO' => ZaloInboundAudioContent::class, 'BUSINESS_CARD' => ZaloInboundBusinessCardContent::class, 'FILE' => ZaloInboundFileContent::class, 'FOLLOW' => ZaloInboundFollowContent::class, 'GIF' => ZaloInboundGifContent::class, 'IMAGE' => ZaloInboundImageContent::class, 'LINK' => ZaloInboundLinkContent::class, 'LOCATION' => ZaloInboundLocationContent::class, 'RESPONSE_BUTTON' => ZaloInboundResponseButtonContent::class, 'STICKER' => ZaloInboundStickerContent::class, 'TEXT' => ZaloInboundTextContent::class, 'UNFOLLOW' => ZaloInboundUnfollowContent::class, 'UNKNOWN' => ZaloInboundUnknownContent::class, 'USER_FEEDBACK' => ZaloInboundUserFeedbackContent::class, 'USER_SUBMIT_INFO' => ZaloInboundUserSubmitInfoContent::class, 'VIDEO' => ZaloInboundVideoContent::class]), Required]
    public ZaloInboundAudioContent|ZaloInboundBusinessCardContent|ZaloInboundFileContent|ZaloInboundFollowContent|ZaloInboundGifContent|ZaloInboundImageContent|ZaloInboundLinkContent|ZaloInboundLocationContent|ZaloInboundResponseButtonContent|ZaloInboundStickerContent|ZaloInboundTextContent|ZaloInboundUnfollowContent|ZaloInboundUnknownContent|ZaloInboundUserFeedbackContent|ZaloInboundUserSubmitInfoContent|ZaloInboundVideoContent $message;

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
