<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ButtonFacebookTemplatePayload;

use \InfobipSDK\DTOs\{CallButton, PostbackButton};
use \InfobipSDK\DTOs\ButtonFacebookTemplatePayload\UrlButton;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['CALL' => CallButton::class, 'POSTBACK' => PostbackButton::class, 'URL' => UrlButton::class])]
    protected CallButton|PostbackButton|UrlButton $type;
}
