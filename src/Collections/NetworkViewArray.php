<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NetworkView;
use \TypedArray\TypedCollection;

final class NetworkViewArray extends TypedCollection
{
    protected NetworkView $type;
}
