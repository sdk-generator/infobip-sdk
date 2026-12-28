<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\WhatsAppButtonAction;
use \TypedArray\TypedCollection;

final class WhatsAppButtonActionArray extends TypedCollection
{
    protected WhatsAppButtonAction $type;
}
