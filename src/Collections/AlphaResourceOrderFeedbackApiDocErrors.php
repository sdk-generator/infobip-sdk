<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ResourceOrderFeedbackError;
use \TypedArray\TypedCollection;

final class AlphaResourceOrderFeedbackApiDocErrors extends TypedCollection
{
    protected ResourceOrderFeedbackError $type;
}
