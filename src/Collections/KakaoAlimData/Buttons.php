<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\KakaoAlimData;

use \InfobipSDK\DTOs\{
    KakaoAlimAddChannelButton, KakaoAlimAppLinkButton, KakaoAlimBotKeywordButton, KakaoAlimChatbotSwitchButton,
    KakaoAlimDeliveryTrackingAlimButton, KakaoAlimMessageDeliveryButton, KakaoAlimUrlButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['ADD_CHANNEL' => KakaoAlimAddChannelButton::class, 'APP_LINK' => KakaoAlimAppLinkButton::class, 'BOT_KEYWORD' => KakaoAlimBotKeywordButton::class, 'CHATBOT_SWITCH' => KakaoAlimChatbotSwitchButton::class, 'DELIVERY_TRACKING' => KakaoAlimDeliveryTrackingAlimButton::class, 'MESSAGE_DELIVERY' => KakaoAlimMessageDeliveryButton::class, 'URL' => KakaoAlimUrlButton::class])]
    protected KakaoAlimAddChannelButton|KakaoAlimAppLinkButton|KakaoAlimBotKeywordButton|KakaoAlimChatbotSwitchButton|KakaoAlimDeliveryTrackingAlimButton|KakaoAlimMessageDeliveryButton|KakaoAlimUrlButton $type;
}
