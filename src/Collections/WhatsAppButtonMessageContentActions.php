<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\WhatsAppButtonAction;
use \TypedArray\TypedCollection;

final class WhatsAppButtonMessageContentActions extends TypedCollection
{
    protected WhatsAppButtonAction $type;
}
