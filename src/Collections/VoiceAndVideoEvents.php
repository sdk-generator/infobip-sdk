<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event15;
use \TypedArray\TypedCollection;

final class VoiceAndVideoEvents extends TypedCollection
{
    protected Event15 $type;
}
