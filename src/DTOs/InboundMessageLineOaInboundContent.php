<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundMessageLineOaInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['ACCOUNT_LINK' => LineOaInboundAccountLinkEventContent::class, 'AUDIO' => LineOaInboundAudioContent::class, 'BEACON' => LineOaInboundBeaconEventContent::class, 'FILE' => LineOaInboundFileContent::class, 'FOLLOW' => LineOaInboundFollowEventContent::class, 'IMAGE' => LineOaInboundImageContent::class, 'JOIN' => LineOaInboundJoinEventContent::class, 'LEAVE' => LineOaInboundLeaveEventContent::class, 'LOCATION' => LineOaInboundLocationContent::class, 'MEMBER_JOIN' => LineOaInboundMemberJoinEventContent::class, 'MEMBER_LEAVE' => LineOaInboundMemberLeaveEventContent::class, 'POSTBACK' => LineOaInboundPostbackEventContent::class, 'STICKER' => LineOaInboundStickerContent::class, 'TEXT' => LineOaInboundTextContent::class, 'THINGS' => LineOaInboundThingsEventContent::class, 'UNFOLLOW' => LineOaInboundUnFollowEventContent::class, 'UNSEND' => LineOaInboundUnsendEventContent::class, 'VIDEO' => LineOaInboundVideoContent::class]), Required]
    public LineOaInboundAccountLinkEventContent|LineOaInboundAudioContent|LineOaInboundBeaconEventContent|LineOaInboundFileContent|LineOaInboundFollowEventContent|LineOaInboundImageContent|LineOaInboundJoinEventContent|LineOaInboundLeaveEventContent|LineOaInboundLocationContent|LineOaInboundMemberJoinEventContent|LineOaInboundMemberLeaveEventContent|LineOaInboundPostbackEventContent|LineOaInboundStickerContent|LineOaInboundTextContent|LineOaInboundThingsEventContent|LineOaInboundUnFollowEventContent|LineOaInboundUnsendEventContent|LineOaInboundVideoContent $message;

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
