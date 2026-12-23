<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BlocklistResponse;
use \TypedArray\TypedCollection;

final class BlocklistGetResponseResults extends TypedCollection
{
    protected BlocklistResponse $type;
}
