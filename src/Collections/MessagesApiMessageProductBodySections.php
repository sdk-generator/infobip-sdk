<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMessageProductSection;
use \TypedArray\TypedCollection;

final class MessagesApiMessageProductBodySections extends TypedCollection
{
    protected MessagesApiMessageProductSection $type;
}
