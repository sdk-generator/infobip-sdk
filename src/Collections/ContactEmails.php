<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Email;
use \TypedArray\TypedCollection;

final class ContactEmails extends TypedCollection
{
    protected Email $type;
}
