<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SeenReport2;
use \TypedArray\TypedCollection;

final class SeenReportsResults extends TypedCollection
{
    protected SeenReport2 $type;
}
