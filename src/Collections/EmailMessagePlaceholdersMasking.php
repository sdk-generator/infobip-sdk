<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PlaceholderMasking;
use \TypedArray\TypedCollection;

final class EmailMessagePlaceholdersMasking extends TypedCollection
{
    protected PlaceholderMasking $type;
}
