<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BaselineBoxComponentContentsItem;
use \TypedArray\TypedCollection;

final class BaselineBoxComponentContents extends TypedCollection
{
    protected BaselineBoxComponentContentsItem $type;
}
