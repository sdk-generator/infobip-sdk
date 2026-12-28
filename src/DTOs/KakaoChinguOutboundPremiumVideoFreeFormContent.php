<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundPremiumVideoFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Discriminator('type', ['ADD_CHANNEL' => RichContentFreeFormAddChannelButton::class, 'APP_LINK' => RichContentFreeFormAppLinkButton::class, 'BOT_KEYWORD' => RichContentFreeFormBotKeywordButton::class, 'BUSINESS_FORM' => RichContentFreeFormBusinessFormButton::class, 'MESSAGE_DELIVERY' => RichContentFreeFormMessageDeliveryButton::class, 'URL' => RichContentFreeFormUrlButton::class])]
    public RichContentFreeFormAddChannelButton|RichContentFreeFormAppLinkButton|RichContentFreeFormBotKeywordButton|RichContentFreeFormBusinessFormButton|RichContentFreeFormMessageDeliveryButton|RichContentFreeFormUrlButton $button;

    #[Length(min: 0, max: 76)]
    public string $content;

    public LongDescriptionCoupon $coupon;

    #[Length(min: 0, max: 20)]
    public string $header;

    #[Required]
    public FreeFormVideo $video;
}
