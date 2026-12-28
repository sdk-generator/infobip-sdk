<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundMessageInstagramDmInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['AUDIO' => InstagramDmInboundAudioContent::class, 'FILE' => InstagramDmInboundFileContent::class, 'IG_POST' => InstagramDmInboundIgPostContent::class, 'IG_REEL' => InstagramDmInboundIgReelContent::class, 'IMAGE' => InstagramDmInboundImageContent::class, 'LOCATION' => InstagramDmInboundLocationCoordinatesContent::class, 'LOCATION_URL' => InstagramDmInboundLocationUrlContent::class, 'POSTBACK' => InstagramDmInboundPostbackContent::class, 'PRODUCT' => InstagramDmInboundProductContent::class, 'SHARE' => InstagramDmInboundShareContent::class, 'STORY_MENTION' => MentionInstagramDmInboundStoryContent::class, 'TEXT' => InstagramDmInboundTextContent::class, 'UNKNOWN' => InstagramDmInboundUnknownContent::class, 'URL' => InstagramDmInboundUrlContent::class, 'VIDEO' => InstagramDmInboundVideoContent::class]), Required]
    public InstagramDmInboundAudioContent|InstagramDmInboundFileContent|InstagramDmInboundIgPostContent|InstagramDmInboundIgReelContent|InstagramDmInboundImageContent|InstagramDmInboundLocationCoordinatesContent|InstagramDmInboundLocationUrlContent|InstagramDmInboundPostbackContent|InstagramDmInboundProductContent|InstagramDmInboundShareContent|InstagramDmInboundTextContent|InstagramDmInboundUnknownContent|InstagramDmInboundUrlContent|InstagramDmInboundVideoContent|MentionInstagramDmInboundStoryContent $message;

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
