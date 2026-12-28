<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Conference;
use \TypedArray\TypedCollection;

final class ConferenceArray extends TypedCollection
{
    protected Conference $type;
}
