<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\CreateFlowRequest;

use \InfobipSDK\Enums\FlowCategory;
use \TypedArray\TypedCollection;

final class Categories extends TypedCollection
{
    protected FlowCategory $type;
}
