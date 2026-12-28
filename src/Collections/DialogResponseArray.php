<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DialogResponse;
use \TypedArray\TypedCollection;

final class DialogResponseArray extends TypedCollection
{
    protected DialogResponse $type;
}
