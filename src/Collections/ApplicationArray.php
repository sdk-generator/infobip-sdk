<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Application;
use \TypedArray\TypedCollection;

final class ApplicationArray extends TypedCollection
{
    protected Application $type;
}
