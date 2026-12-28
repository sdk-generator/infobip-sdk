<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Rcs\Resource1\Senders\Post;

use \InfobipSDK\DTOs\Rcs\Resource1\Senders\Post\Email;
use \TypedArray\TypedCollection;

final class EmailArray extends TypedCollection
{
    protected Email $type;
}
