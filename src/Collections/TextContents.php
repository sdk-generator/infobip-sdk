<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Span;
use \TypedArray\TypedCollection;

final class TextContents extends TypedCollection
{
    protected Span $type;
}
