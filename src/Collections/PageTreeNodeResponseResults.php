<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TreeNodeResponse;
use \TypedArray\TypedCollection;

final class PageTreeNodeResponseResults extends TypedCollection
{
    protected TreeNodeResponse $type;
}
