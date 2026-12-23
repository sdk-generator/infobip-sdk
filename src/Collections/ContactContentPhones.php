<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PhoneContent;
use \TypedArray\TypedCollection;

final class ContactContentPhones extends TypedCollection
{
    protected PhoneContent $type;
}
