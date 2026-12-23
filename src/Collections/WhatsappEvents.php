<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event17;
use \TypedArray\TypedCollection;

final class WhatsappEvents extends TypedCollection
{
    protected Event17 $type;
}
