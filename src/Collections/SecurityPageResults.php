<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Security5;
use \TypedArray\TypedCollection;

final class SecurityPageResults extends TypedCollection
{
    protected Security5 $type;
}
