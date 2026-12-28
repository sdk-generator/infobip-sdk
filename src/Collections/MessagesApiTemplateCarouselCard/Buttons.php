<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MessagesApiTemplateCarouselCard;

use \InfobipSDK\DTOs\{
    MessagesApiCarouselTemplateOpenUrlButton, MessagesApiCarouselTemplatePhoneNumberButton,
    MessagesApiCarouselTemplateQuickReplyButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['OPEN_URL' => MessagesApiCarouselTemplateOpenUrlButton::class, 'PHONE_NUMBER' => MessagesApiCarouselTemplatePhoneNumberButton::class, 'QUICK_REPLY' => MessagesApiCarouselTemplateQuickReplyButton::class])]
    protected MessagesApiCarouselTemplateOpenUrlButton|MessagesApiCarouselTemplatePhoneNumberButton|MessagesApiCarouselTemplateQuickReplyButton $type;
}
