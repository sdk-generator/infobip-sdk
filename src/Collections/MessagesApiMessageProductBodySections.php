<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMessageProductSection;
use \TypedArray\TypedCollection;

final class MessagesApiMessageProductBodySections extends TypedCollection
{
    protected MessagesApiMessageProductSection $type;
}
