<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Tag;
use \TypedArray\TypedCollection;

final class TagAddedEventPayloadTags extends TypedCollection
{
    protected Tag $type;
}
