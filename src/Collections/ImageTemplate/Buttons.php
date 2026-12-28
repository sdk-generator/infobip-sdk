<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ImageTemplate;

use \InfobipSDK\DTOs\{
    AddChannelTextAndImageButton, AppLinkTextAndImageButton, BotKeywordTextAndImageButton,
    BusinessFormTextAndImageButton, MessageDeliveryTextAndImageButton, UrlTextAndImageButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['ADD_CHANNEL' => AddChannelTextAndImageButton::class, 'APP_LINK' => AppLinkTextAndImageButton::class, 'BOT_KEYWORD' => BotKeywordTextAndImageButton::class, 'BUSINESS_FORM' => BusinessFormTextAndImageButton::class, 'MESSAGE_DELIVERY' => MessageDeliveryTextAndImageButton::class, 'URL' => UrlTextAndImageButton::class])]
    protected AddChannelTextAndImageButton|AppLinkTextAndImageButton|BotKeywordTextAndImageButton|BusinessFormTextAndImageButton|MessageDeliveryTextAndImageButton|UrlTextAndImageButton $type;
}
