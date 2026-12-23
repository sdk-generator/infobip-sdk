<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{
    KakaoSangdamChatbotSwitchButton, KakaoSangdamOpenApplicationButton, KakaoSangdamOpenUrlButton,
    KakaoSangdamReplyButton, KakaoSangdamReplyWithTextButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class KakaoSangdamOutboundButtonListContentButtons extends TypedCollection
{
    #[Discriminator('type', ['CHATBOT_SWITCH' => KakaoSangdamChatbotSwitchButton::class, 'OPEN_APPLICATION' => KakaoSangdamOpenApplicationButton::class, 'OPEN_URL' => KakaoSangdamOpenUrlButton::class, 'REPLY' => KakaoSangdamReplyButton::class, 'REPLY_WITH_TEXT' => KakaoSangdamReplyWithTextButton::class])]
    protected KakaoSangdamChatbotSwitchButton|KakaoSangdamOpenApplicationButton|KakaoSangdamOpenUrlButton|KakaoSangdamReplyButton|KakaoSangdamReplyWithTextButton $type;
}
