<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\KakaoChinguData;

use \InfobipSDK\DTOs\{
    KakaoChinguAppLinkButton, KakaoChinguBotKeywordButton, KakaoChinguMessageDeliveryButton, KakaoChinguUrlButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['APP_LINK' => KakaoChinguAppLinkButton::class, 'BOT_KEYWORD' => KakaoChinguBotKeywordButton::class, 'MESSAGE_DELIVERY' => KakaoChinguMessageDeliveryButton::class, 'URL' => KakaoChinguUrlButton::class])]
    protected KakaoChinguAppLinkButton|KakaoChinguBotKeywordButton|KakaoChinguMessageDeliveryButton|KakaoChinguUrlButton $type;
}
