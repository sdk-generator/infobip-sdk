<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AppleMfbMessage;
use \TypedArray\TypedCollection;

final class AppleMfbRequestMessages extends TypedCollection
{
    protected AppleMfbMessage $type;
}
