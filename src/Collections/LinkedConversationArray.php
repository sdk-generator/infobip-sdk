<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LinkedConversation;
use \TypedArray\TypedCollection;

final class LinkedConversationArray extends TypedCollection
{
    protected LinkedConversation $type;
}
