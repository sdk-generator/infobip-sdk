<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ContactContent;
use \TypedArray\TypedCollection;

final class ContactsContentContacts extends TypedCollection
{
    protected ContactContent $type;
}
