<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InboundContact;

use \InfobipSDK\DTOs\InboundContact\Email;
use \TypedArray\TypedCollection;

final class EmailArray extends TypedCollection
{
    protected Email $type;
}
