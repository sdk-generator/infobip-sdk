<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CallingPermissionAction;
use \TypedArray\TypedCollection;

final class WhatsAppCallingPermissionResponseActions extends TypedCollection
{
    protected CallingPermissionAction $type;
}
