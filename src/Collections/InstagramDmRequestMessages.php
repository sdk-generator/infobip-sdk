<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InstagramDmMessage;
use \TypedArray\TypedCollection;

final class InstagramDmRequestMessages extends TypedCollection
{
    protected InstagramDmMessage $type;
}
