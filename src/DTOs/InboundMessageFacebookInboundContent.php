<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundMessageFacebookInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['AUDIO' => FacebookInboundAudioContent::class, 'FALLBACK' => FacebookInboundFallbackContent::class, 'FILE' => FacebookInboundFileContent::class, 'IMAGE' => FacebookInboundImageContent::class, 'LOCATION' => FacebookInboundLocationCoordinatesContent::class, 'LOCATION_URL' => FacebookInboundLocationUrlContent::class, 'POSTBACK' => FacebookInboundPostbackContent::class, 'TEXT' => FacebookInboundTextContent::class, 'UNKNOWN' => FacebookInboundUnknownContent::class, 'URL' => FacebookInboundUrlContent::class, 'VIDEO' => FacebookInboundVideoContent::class]), Required]
    public FacebookInboundAudioContent|FacebookInboundFallbackContent|FacebookInboundFileContent|FacebookInboundImageContent|FacebookInboundLocationCoordinatesContent|FacebookInboundLocationUrlContent|FacebookInboundPostbackContent|FacebookInboundTextContent|FacebookInboundUnknownContent|FacebookInboundUrlContent|FacebookInboundVideoContent $message;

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
