<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215InboundMessageKakaoSangdamInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['AUDIO' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundAudioContent::class, 'EXPIRED_SESSION' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundExpiredSessionContent::class, 'FILE' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundFileContent::class, 'IMAGE' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundImageContent::class, 'TEXT' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundTextContent::class, 'VIDEO' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundVideoContent::class]), Required]
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundAudioContent|N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundExpiredSessionContent|N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundFileContent|N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundImageContent|N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundTextContent|N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamInboundVideoContent $message;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    #[Required]
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215MessagePrice $price;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $to;
}
