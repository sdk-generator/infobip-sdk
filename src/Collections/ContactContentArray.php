<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ContactContent;
use \TypedArray\TypedCollection;

final class ContactContentArray extends TypedCollection
{
    protected ContactContent $type;
}
