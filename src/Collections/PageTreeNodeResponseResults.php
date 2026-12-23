<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TreeNodeResponse;
use \TypedArray\TypedCollection;

final class PageTreeNodeResponseResults extends TypedCollection
{
    protected TreeNodeResponse $type;
}
