<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Tag;
use \TypedArray\TypedCollection;

final class TagRemovedEventPayloadTags extends TypedCollection
{
    protected Tag $type;
}
