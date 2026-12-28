<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Line\Resource1\Messages\Post;

use \InfobipSDK\DTOs\Line\Resource1\Messages\Post\Span;
use \TypedArray\TypedCollection;

final class SpanArray extends TypedCollection
{
    protected Span $type;
}
