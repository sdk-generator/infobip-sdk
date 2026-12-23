<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ConversationApiModel;
use \TypedArray\TypedCollection;

final class ConversationResultPageConversations extends TypedCollection
{
    protected ConversationApiModel $type;
}
