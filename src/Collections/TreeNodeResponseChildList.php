<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TreeNodeResponse;
use \TypedArray\TypedCollection;

final class TreeNodeResponseChildList extends TypedCollection
{
    protected TreeNodeResponse $type;
}
