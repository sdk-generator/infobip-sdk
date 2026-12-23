<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BlocklistCreate;
use \TypedArray\TypedCollection;

final class BlocklistCreateRequestBlocklist extends TypedCollection
{
    protected BlocklistCreate $type;
}
