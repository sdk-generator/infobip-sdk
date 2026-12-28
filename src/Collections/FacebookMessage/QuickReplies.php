<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\FacebookMessage;

use \InfobipSDK\DTOs\{FacebookMtEmailQuickReply, PhoneNumberFacebookMtQuickReply, TextFacebookMtQuickReply};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class QuickReplies extends TypedCollection
{
    #[Discriminator('type', ['EMAIL' => FacebookMtEmailQuickReply::class, 'PHONE_NUMBER' => PhoneNumberFacebookMtQuickReply::class, 'TEXT' => TextFacebookMtQuickReply::class])]
    protected FacebookMtEmailQuickReply|PhoneNumberFacebookMtQuickReply|TextFacebookMtQuickReply $type;
}
