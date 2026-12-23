<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ResourceOrderFeedbackError;
use \TypedArray\TypedCollection;

final class RcsSenderResourceOrderFeedbackApiDocErrors extends TypedCollection
{
    protected ResourceOrderFeedbackError $type;
}
