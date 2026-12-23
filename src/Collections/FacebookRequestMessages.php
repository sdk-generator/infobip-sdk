<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FacebookMessage;
use \TypedArray\TypedCollection;

final class FacebookRequestMessages extends TypedCollection
{
    protected FacebookMessage $type;
}
