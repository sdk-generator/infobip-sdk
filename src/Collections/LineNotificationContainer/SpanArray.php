<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\LineNotificationContainer;

use \InfobipSDK\DTOs\LineNotificationContainer\Span;
use \TypedArray\TypedCollection;

final class SpanArray extends TypedCollection
{
    protected Span $type;
}
