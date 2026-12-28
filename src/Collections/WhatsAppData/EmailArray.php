<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WhatsAppData;

use \InfobipSDK\DTOs\WhatsAppData\Email;
use \TypedArray\TypedCollection;

final class EmailArray extends TypedCollection
{
    protected Email $type;
}
