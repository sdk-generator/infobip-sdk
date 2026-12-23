<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Layout;
use \TypedArray\TypedCollection;

final class ThemeLayouts extends TypedCollection
{
    protected Layout $type;
}
