<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Whatsapp\Resource1\Templates\Get\Query;

use \InfobipSDK\Enums\Whatsapp\Resource1\Senders\BySender\Templates\Get\Status as GetStatus;
use \TypedArray\TypedCollection;

final class Status extends TypedCollection
{
    protected GetStatus $type;
}
