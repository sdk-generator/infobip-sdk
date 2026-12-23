<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMessageShipping;
use \TypedArray\TypedCollection;

final class MessagesApiMessageOrderRequestBodyShippings extends TypedCollection
{
    protected MessagesApiMessageShipping $type;
}
