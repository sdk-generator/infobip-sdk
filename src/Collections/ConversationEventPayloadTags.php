<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Tag;
use \TypedArray\TypedCollection;

final class ConversationEventPayloadTags extends TypedCollection
{
    protected Tag $type;
}
