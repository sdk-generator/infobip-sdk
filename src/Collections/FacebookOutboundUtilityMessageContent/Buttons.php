<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\FacebookOutboundUtilityMessageContent;

use \InfobipSDK\DTOs\{UtilityPostbackParameter, UtilityUrlParameter};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['POSTBACK' => UtilityPostbackParameter::class, 'URL' => UtilityUrlParameter::class])]
    protected UtilityPostbackParameter|UtilityUrlParameter $type;
}
