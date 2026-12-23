<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{CallButton, PostbackButton, UrlButton2};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class ButtonFacebookTemplatePayloadButtons extends TypedCollection
{
    #[Discriminator('type', ['CALL' => CallButton::class, 'POSTBACK' => PostbackButton::class, 'URL' => UrlButton2::class])]
    protected CallButton|PostbackButton|UrlButton2 $type;
}
