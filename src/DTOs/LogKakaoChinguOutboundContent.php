<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format};
use \SDKRuntime\Models\DTO;

final class LogKakaoChinguOutboundContent extends DTO
{
    public string $bulkId;

    public string $campaignReferenceId;

    #[Discriminator('type', ['CAROUSEL_COMMERCE_FREE_FORM' => KakaoChinguOutboundCarouselCommerceFreeFormContent::class, 'CAROUSEL_FREE_FORM' => KakaoChinguOutboundCarouselFreeFormContent::class, 'COMMERCE_FREE_FORM' => KakaoChinguOutboundCommerceFreeFormContent::class, 'IMAGE_FREE_FORM' => KakaoChinguOutboundImageFreeFormContent::class, 'IMAGE_VARIABLE' => KakaoChinguOutboundImageVariableContent::class, 'IMAGE_WIDE_FREE_FORM' => KakaoChinguOutboundImageWideFreeFormContent::class, 'IMAGE_WIDE_VARIABLE' => KakaoChinguOutboundImageWideVariableContent::class, 'ITEM_LIST_FREE_FORM' => KakaoChinguOutboundItemListFreeFormContent::class, 'ITEM_LIST_VARIABLE' => KakaoChinguOutboundItemListVariableContent::class, 'PREMIUM_VIDEO_FREE_FORM' => KakaoChinguOutboundPremiumVideoFreeFormContent::class, 'TEXT_FREE_FORM' => KakaoChinguOutboundTextFreeFormContent::class, 'TEXT_VARIABLE' => KakaoChinguOutboundTextVariableContent::class])]
    public KakaoChinguOutboundCarouselCommerceFreeFormContent|KakaoChinguOutboundCarouselFreeFormContent|KakaoChinguOutboundCommerceFreeFormContent|KakaoChinguOutboundImageFreeFormContent|KakaoChinguOutboundImageVariableContent|KakaoChinguOutboundImageWideFreeFormContent|KakaoChinguOutboundImageWideVariableContent|KakaoChinguOutboundItemListFreeFormContent|KakaoChinguOutboundItemListVariableContent|KakaoChinguOutboundPremiumVideoFreeFormContent|KakaoChinguOutboundTextFreeFormContent|KakaoChinguOutboundTextVariableContent $content;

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
