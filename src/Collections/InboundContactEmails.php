<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Email6;
use \TypedArray\TypedCollection;

final class InboundContactEmails extends TypedCollection
{
    protected Email6 $type;
}
