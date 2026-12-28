<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TagSimpleResponse;
use \TypedArray\TypedCollection;

final class TagSimpleResponseArray extends TypedCollection
{
    protected TagSimpleResponse $type;
}
