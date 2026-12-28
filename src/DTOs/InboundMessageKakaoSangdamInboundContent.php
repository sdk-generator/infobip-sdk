<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundMessageKakaoSangdamInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['AUDIO' => KakaoSangdamInboundAudioContent::class, 'EXPIRED_SESSION' => KakaoSangdamInboundExpiredSessionContent::class, 'FILE' => KakaoSangdamInboundFileContent::class, 'IMAGE' => KakaoSangdamInboundImageContent::class, 'TEXT' => KakaoSangdamInboundTextContent::class, 'VIDEO' => KakaoSangdamInboundVideoContent::class]), Required]
    public KakaoSangdamInboundAudioContent|KakaoSangdamInboundExpiredSessionContent|KakaoSangdamInboundFileContent|KakaoSangdamInboundImageContent|KakaoSangdamInboundTextContent|KakaoSangdamInboundVideoContent $message;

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
