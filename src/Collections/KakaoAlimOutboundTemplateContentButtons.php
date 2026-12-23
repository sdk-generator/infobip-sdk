<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{
    AddChannelButton, AppLinkButton, BotKeywordButton, ChatbotSwitchButton, DeliveryTrackingButton,
    MessageDeliveryButton, UrlButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class KakaoAlimOutboundTemplateContentButtons extends TypedCollection
{
    #[Discriminator('type', ['ADD_CHANNEL' => AddChannelButton::class, 'APP_LINK' => AppLinkButton::class, 'BOT_KEYWORD' => BotKeywordButton::class, 'CHATBOT_SWITCH' => ChatbotSwitchButton::class, 'DELIVERY_TRACKING' => DeliveryTrackingButton::class, 'MESSAGE_DELIVERY' => MessageDeliveryButton::class, 'URL' => UrlButton::class])]
    protected AddChannelButton|AppLinkButton|BotKeywordButton|ChatbotSwitchButton|DeliveryTrackingButton|MessageDeliveryButton|UrlButton $type;
}
