<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Application;
use \TypedArray\TypedCollection;

final class PageApplicationResults extends TypedCollection
{
    protected Application $type;
}
