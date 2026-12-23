<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\FlowCategory;
use \TypedArray\TypedCollection;

final class UpdateFlowRequestCategories extends TypedCollection
{
    protected FlowCategory $type;
}
