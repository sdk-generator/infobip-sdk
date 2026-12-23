<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ResourceOrderFeedbackError;
use \TypedArray\TypedCollection;

final class AlphaResourceOrderFeedbackApiDocErrors extends TypedCollection
{
    protected ResourceOrderFeedbackError $type;
}
