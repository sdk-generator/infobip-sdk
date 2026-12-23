<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Destination3;
use \TypedArray\TypedCollection;

final class WhatsAppEventDestinations extends TypedCollection
{
    protected Destination3 $type;
}
