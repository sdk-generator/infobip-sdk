<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ResourceOrderFeedbackError;
use \TypedArray\TypedCollection;

final class AlphaWebhookFeedbackApiDocErrors extends TypedCollection
{
    protected ResourceOrderFeedbackError $type;
}
