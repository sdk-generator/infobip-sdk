<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PlaceholderMasking;
use \TypedArray\TypedCollection;

final class PlaceholderMaskingArray extends TypedCollection
{
    protected PlaceholderMasking $type;
}
