<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ImageWideTemplate;

use \InfobipSDK\DTOs\{
    AddChannelGeneralButton, AppLinkGeneralButton, BotKeywordGeneralButton, BusinessFormGeneralButton,
    MessageDeliveryGeneralButton, UrlGeneralButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['ADD_CHANNEL' => AddChannelGeneralButton::class, 'APP_LINK' => AppLinkGeneralButton::class, 'BOT_KEYWORD' => BotKeywordGeneralButton::class, 'BUSINESS_FORM' => BusinessFormGeneralButton::class, 'MESSAGE_DELIVERY' => MessageDeliveryGeneralButton::class, 'URL' => UrlGeneralButton::class])]
    protected AddChannelGeneralButton|AppLinkGeneralButton|BotKeywordGeneralButton|BusinessFormGeneralButton|MessageDeliveryGeneralButton|UrlGeneralButton $type;
}
