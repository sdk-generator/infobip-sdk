<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{FacebookMtEmailQuickReply, PhoneNumberFacebookMtQuickReply, TextFacebookMtQuickReply};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class FacebookMessageQuickReplies extends TypedCollection
{
    #[Discriminator('type', ['EMAIL' => FacebookMtEmailQuickReply::class, 'PHONE_NUMBER' => PhoneNumberFacebookMtQuickReply::class, 'TEXT' => TextFacebookMtQuickReply::class])]
    protected FacebookMtEmailQuickReply|PhoneNumberFacebookMtQuickReply|TextFacebookMtQuickReply $type;
}
