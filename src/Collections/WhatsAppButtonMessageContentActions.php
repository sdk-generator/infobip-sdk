<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\WhatsAppButtonAction;
use \TypedArray\TypedCollection;

final class WhatsAppButtonMessageContentActions extends TypedCollection
{
    protected WhatsAppButtonAction $type;
}
