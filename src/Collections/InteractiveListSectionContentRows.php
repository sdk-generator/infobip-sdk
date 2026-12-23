<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InteractiveRowContent;
use \TypedArray\TypedCollection;

final class InteractiveListSectionContentRows extends TypedCollection
{
    protected InteractiveRowContent $type;
}
