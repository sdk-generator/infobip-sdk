<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\KakaoChinguOutboundImageFreeFormContent;

use \InfobipSDK\DTOs\{
    TextAndImageFreeFormAddChannelButton, TextAndImageFreeFormAppLinkButton, TextAndImageFreeFormBotKeywordButton,
    TextAndImageFreeFormBusinessFormButton, TextAndImageFreeFormMessageDeliveryButton, TextAndImageFreeFormUrlButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['ADD_CHANNEL' => TextAndImageFreeFormAddChannelButton::class, 'APP_LINK' => TextAndImageFreeFormAppLinkButton::class, 'BOT_KEYWORD' => TextAndImageFreeFormBotKeywordButton::class, 'BUSINESS_FORM' => TextAndImageFreeFormBusinessFormButton::class, 'MESSAGE_DELIVERY' => TextAndImageFreeFormMessageDeliveryButton::class, 'URL' => TextAndImageFreeFormUrlButton::class])]
    protected TextAndImageFreeFormAddChannelButton|TextAndImageFreeFormAppLinkButton|TextAndImageFreeFormBotKeywordButton|TextAndImageFreeFormBusinessFormButton|TextAndImageFreeFormMessageDeliveryButton|TextAndImageFreeFormUrlButton $type;
}
