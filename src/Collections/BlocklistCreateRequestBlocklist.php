<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BlocklistCreate;
use \TypedArray\TypedCollection;

final class BlocklistCreateRequestBlocklist extends TypedCollection
{
    protected BlocklistCreate $type;
}
