<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FormField;
use \TypedArray\TypedCollection;

final class ClosedConversationEventPayloadFormFields extends TypedCollection
{
    protected FormField $type;
}
