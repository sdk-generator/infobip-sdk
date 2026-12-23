<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ResourceOrderFeedbackError;
use \TypedArray\TypedCollection;

final class AlphaWebhookFeedbackApiDocErrors extends TypedCollection
{
    protected ResourceOrderFeedbackError $type;
}
