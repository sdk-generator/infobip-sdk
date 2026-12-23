<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EmailContent;
use \TypedArray\TypedCollection;

final class ContactContentEmails extends TypedCollection
{
    protected EmailContent $type;
}
