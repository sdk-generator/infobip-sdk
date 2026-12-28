<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MessagesApiTemplateMessageContent;

use \InfobipSDK\DTOs\{
    MessagesApiTemplateAddChannelButton, MessagesApiTemplateAppLinkButton, MessagesApiTemplateBotKeywordButton,
    MessagesApiTemplateCatalogButton, MessagesApiTemplateChatbotSwitchButton, MessagesApiTemplateCopyCodeButton,
    MessagesApiTemplateDeliveryTrackingButton, MessagesApiTemplateFlowButton, MessagesApiTemplateMessageDeliveryButton,
    MessagesApiTemplateMultiProductButton, MessagesApiTemplateOpenUrlButton, MessagesApiTemplatePhoneNumberButton,
    MessagesApiTemplateQuickReplyButton, MessagesApiTemplateUrlWithTextButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['ADD_CHANNEL' => MessagesApiTemplateAddChannelButton::class, 'APP_LINK' => MessagesApiTemplateAppLinkButton::class, 'BOT_KEYWORD' => MessagesApiTemplateBotKeywordButton::class, 'CATALOG' => MessagesApiTemplateCatalogButton::class, 'CHATBOT_SWITCH' => MessagesApiTemplateChatbotSwitchButton::class, 'COPY_CODE' => MessagesApiTemplateCopyCodeButton::class, 'DELIVERY_TRACKING' => MessagesApiTemplateDeliveryTrackingButton::class, 'FLOW' => MessagesApiTemplateFlowButton::class, 'MESSAGE_DELIVERY' => MessagesApiTemplateMessageDeliveryButton::class, 'MULTI_PRODUCT' => MessagesApiTemplateMultiProductButton::class, 'OPEN_URL' => MessagesApiTemplateOpenUrlButton::class, 'PHONE_NUMBER' => MessagesApiTemplatePhoneNumberButton::class, 'QUICK_REPLY' => MessagesApiTemplateQuickReplyButton::class, 'URL_WITH_TEXT' => MessagesApiTemplateUrlWithTextButton::class])]
    protected MessagesApiTemplateAddChannelButton|MessagesApiTemplateAppLinkButton|MessagesApiTemplateBotKeywordButton|MessagesApiTemplateCatalogButton|MessagesApiTemplateChatbotSwitchButton|MessagesApiTemplateCopyCodeButton|MessagesApiTemplateDeliveryTrackingButton|MessagesApiTemplateFlowButton|MessagesApiTemplateMessageDeliveryButton|MessagesApiTemplateMultiProductButton|MessagesApiTemplateOpenUrlButton|MessagesApiTemplatePhoneNumberButton|MessagesApiTemplateQuickReplyButton|MessagesApiTemplateUrlWithTextButton $type;
}
