<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InboundContactMessage;

use \InfobipSDK\DTOs\InboundContactMessage\Email;
use \TypedArray\TypedCollection;

final class EmailArray extends TypedCollection
{
    protected Email $type;
}
