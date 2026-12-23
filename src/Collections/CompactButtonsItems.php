<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ButtonItem;
use \TypedArray\TypedCollection;

final class CompactButtonsItems extends TypedCollection
{
    protected ButtonItem $type;
}
