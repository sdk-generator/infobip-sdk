<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Conference;
use \TypedArray\TypedCollection;

final class ConferencePageResults extends TypedCollection
{
    protected Conference $type;
}
