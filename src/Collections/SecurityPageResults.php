<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Security5;
use \TypedArray\TypedCollection;

final class SecurityPageResults extends TypedCollection
{
    protected Security5 $type;
}
