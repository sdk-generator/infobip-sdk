<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Whatsapp\Resource1\Templates\Get\QueryStatus;
use \TypedArray\TypedCollection;

final class GetAccountWhatsappTemplatesQueryStatus extends TypedCollection
{
    protected QueryStatus $type;
}
