<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Email4;
use \TypedArray\TypedCollection;

final class CreateRcsSenderApiRequestEmails extends TypedCollection
{
    protected Email4 $type;
}
