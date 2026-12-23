<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\AudioCodec;
use \TypedArray\TypedCollection;

final class AuthenticatedSipTrunkUpdateRequestCodecs extends TypedCollection
{
    protected AudioCodec $type;
}
