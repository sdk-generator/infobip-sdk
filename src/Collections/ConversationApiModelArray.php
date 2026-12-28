<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ConversationApiModel;
use \TypedArray\TypedCollection;

final class ConversationApiModelArray extends TypedCollection
{
    protected ConversationApiModel $type;
}
