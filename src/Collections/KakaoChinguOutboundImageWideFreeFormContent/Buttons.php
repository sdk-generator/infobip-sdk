<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\KakaoChinguOutboundImageWideFreeFormContent;

use \InfobipSDK\DTOs\{
    RichContentFreeFormAddChannelButton, RichContentFreeFormAppLinkButton, RichContentFreeFormBotKeywordButton,
    RichContentFreeFormBusinessFormButton, RichContentFreeFormMessageDeliveryButton, RichContentFreeFormUrlButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['ADD_CHANNEL' => RichContentFreeFormAddChannelButton::class, 'APP_LINK' => RichContentFreeFormAppLinkButton::class, 'BOT_KEYWORD' => RichContentFreeFormBotKeywordButton::class, 'BUSINESS_FORM' => RichContentFreeFormBusinessFormButton::class, 'MESSAGE_DELIVERY' => RichContentFreeFormMessageDeliveryButton::class, 'URL' => RichContentFreeFormUrlButton::class])]
    protected RichContentFreeFormAddChannelButton|RichContentFreeFormAppLinkButton|RichContentFreeFormBotKeywordButton|RichContentFreeFormBusinessFormButton|RichContentFreeFormMessageDeliveryButton|RichContentFreeFormUrlButton $type;
}
