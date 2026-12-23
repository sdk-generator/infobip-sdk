<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMessageListSection;
use \TypedArray\TypedCollection;

final class MessagesApiMessageListBodySections extends TypedCollection
{
    protected MessagesApiMessageListSection $type;
}
