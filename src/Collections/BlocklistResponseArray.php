<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BlocklistResponse;
use \TypedArray\TypedCollection;

final class BlocklistResponseArray extends TypedCollection
{
    protected BlocklistResponse $type;
}
