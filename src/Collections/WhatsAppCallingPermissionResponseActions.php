<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallingPermissionAction;
use \TypedArray\TypedCollection;

final class WhatsAppCallingPermissionResponseActions extends TypedCollection
{
    protected CallingPermissionAction $type;
}
