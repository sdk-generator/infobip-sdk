<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BlocklistDelete;
use \TypedArray\TypedCollection;

final class BlocklistDeleteRequestBlocklist extends TypedCollection
{
    protected BlocklistDelete $type;
}
