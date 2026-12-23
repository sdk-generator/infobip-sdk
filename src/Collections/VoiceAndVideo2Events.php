<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event16;
use \TypedArray\TypedCollection;

final class VoiceAndVideo2Events extends TypedCollection
{
    protected Event16 $type;
}
