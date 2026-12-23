<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LiveChatAction;
use \TypedArray\TypedCollection;

final class LiveChatButtonMessageContentButtons extends TypedCollection
{
    protected LiveChatAction $type;
}
