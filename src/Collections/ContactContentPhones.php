<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PhoneContent;
use \TypedArray\TypedCollection;

final class ContactContentPhones extends TypedCollection
{
    protected PhoneContent $type;
}
