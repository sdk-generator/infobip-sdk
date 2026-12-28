<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\CreateRcsSenderApiRequest;

use \InfobipSDK\DTOs\CreateRcsSenderApiRequest\Email;
use \TypedArray\TypedCollection;

final class EmailArray extends TypedCollection
{
    protected Email $type;
}
