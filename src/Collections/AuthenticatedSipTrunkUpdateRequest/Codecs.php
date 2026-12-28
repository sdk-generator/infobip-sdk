<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AuthenticatedSipTrunkUpdateRequest;

use \InfobipSDK\Enums\AudioCodec;
use \TypedArray\TypedCollection;

final class Codecs extends TypedCollection
{
    protected AudioCodec $type;
}
