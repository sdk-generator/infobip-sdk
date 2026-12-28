<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\HeroComponent;

use \InfobipSDK\DTOs\HeroComponent\Span;
use \TypedArray\TypedCollection;

final class SpanArray extends TypedCollection
{
    protected Span $type;
}
