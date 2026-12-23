<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{UtilityPostbackParameter, UtilityUrlParameter};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class FacebookOutboundUtilityMessageContentButtons extends TypedCollection
{
    #[Discriminator('type', ['POSTBACK' => UtilityPostbackParameter::class, 'URL' => UtilityUrlParameter::class])]
    protected UtilityPostbackParameter|UtilityUrlParameter $type;
}
