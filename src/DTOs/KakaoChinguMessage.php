<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamMessageDestinationArray;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguMessage extends DTO
{
    #[Discriminator('type', ['CAROUSEL_COMMERCE_FREE_FORM' => KakaoChinguOutboundCarouselCommerceFreeFormContent::class, 'CAROUSEL_FREE_FORM' => KakaoChinguOutboundCarouselFreeFormContent::class, 'COMMERCE_FREE_FORM' => KakaoChinguOutboundCommerceFreeFormContent::class, 'IMAGE_FREE_FORM' => KakaoChinguOutboundImageFreeFormContent::class, 'IMAGE_VARIABLE' => KakaoChinguOutboundImageVariableContent::class, 'IMAGE_WIDE_FREE_FORM' => KakaoChinguOutboundImageWideFreeFormContent::class, 'IMAGE_WIDE_VARIABLE' => KakaoChinguOutboundImageWideVariableContent::class, 'ITEM_LIST_FREE_FORM' => KakaoChinguOutboundItemListFreeFormContent::class, 'ITEM_LIST_VARIABLE' => KakaoChinguOutboundItemListVariableContent::class, 'PREMIUM_VIDEO_FREE_FORM' => KakaoChinguOutboundPremiumVideoFreeFormContent::class, 'TEXT_FREE_FORM' => KakaoChinguOutboundTextFreeFormContent::class, 'TEXT_VARIABLE' => KakaoChinguOutboundTextVariableContent::class]), Required]
    public KakaoChinguOutboundCarouselCommerceFreeFormContent|KakaoChinguOutboundCarouselFreeFormContent|KakaoChinguOutboundCommerceFreeFormContent|KakaoChinguOutboundImageFreeFormContent|KakaoChinguOutboundImageVariableContent|KakaoChinguOutboundImageWideFreeFormContent|KakaoChinguOutboundImageWideVariableContent|KakaoChinguOutboundItemListFreeFormContent|KakaoChinguOutboundItemListVariableContent|KakaoChinguOutboundPremiumVideoFreeFormContent|KakaoChinguOutboundTextFreeFormContent|KakaoChinguOutboundTextVariableContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamMessageDestinationArray $destinations;

    public KakaoMessageOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public AdvancedWebhooks $webhooks;
}
