<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WhatsAppData;

use \InfobipSDK\DTOs\WhatsAppData\Url;
use \TypedArray\TypedCollection;

final class UrlArray extends TypedCollection
{
    protected Url $type;
}
