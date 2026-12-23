<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMessageShipping;
use \TypedArray\TypedCollection;

final class MessagesApiMessageOrderRequestBodyShippings extends TypedCollection
{
    protected MessagesApiMessageShipping $type;
}
