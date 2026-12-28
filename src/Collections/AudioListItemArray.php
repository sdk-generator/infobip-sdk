<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AudioListItem;
use \TypedArray\TypedCollection;

final class AudioListItemArray extends TypedCollection
{
    protected AudioListItem $type;
}
