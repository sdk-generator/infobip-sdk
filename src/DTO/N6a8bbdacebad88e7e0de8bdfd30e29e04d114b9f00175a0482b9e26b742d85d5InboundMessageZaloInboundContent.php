<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5InboundMessageZaloInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['AUDIO' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundAudioContent::class, 'BUSINESS_CARD' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundBusinessCardContent::class, 'FILE' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundFileContent::class, 'FOLLOW' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundFollowContent::class, 'GIF' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundGifContent::class, 'IMAGE' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundImageContent::class, 'LINK' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundLinkContent::class, 'LOCATION' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundLocationContent::class, 'RESPONSE_BUTTON' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundResponseButtonContent::class, 'STICKER' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundStickerContent::class, 'TEXT' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundTextContent::class, 'UNFOLLOW' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundUnfollowContent::class, 'UNKNOWN' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundUnknownContent::class, 'USER_FEEDBACK' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundUserFeedbackContent::class, 'USER_SUBMIT_INFO' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundUserSubmitInfoContent::class, 'VIDEO' => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundVideoContent::class]), Required]
    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundAudioContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundBusinessCardContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundFileContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundFollowContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundGifContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundImageContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundLinkContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundLocationContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundResponseButtonContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundStickerContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundTextContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundUnfollowContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundUnknownContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundUserFeedbackContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundUserSubmitInfoContent|N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundVideoContent $message;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    #[Required]
    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5MessagePrice $price;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $to;
}
