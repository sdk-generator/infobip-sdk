<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMoEventFormSelection;
use \TypedArray\TypedCollection;

final class MessagesApiMoEventFormContentSelections extends TypedCollection
{
    protected MessagesApiMoEventFormSelection $type;
}
