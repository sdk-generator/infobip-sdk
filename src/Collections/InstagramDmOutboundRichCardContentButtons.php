<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{PostbackInstagramDmButton, UrlInstagramDmButton};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class InstagramDmOutboundRichCardContentButtons extends TypedCollection
{
    #[Discriminator('type', ['POSTBACK' => PostbackInstagramDmButton::class, 'URL' => UrlInstagramDmButton::class])]
    protected PostbackInstagramDmButton|UrlInstagramDmButton $type;
}
