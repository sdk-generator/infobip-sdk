<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Whatsapp\Resource1\Templates\Get\QueryCategory;
use \TypedArray\TypedCollection;

final class GetAccountWhatsappTemplatesQueryCategory extends TypedCollection
{
    protected QueryCategory $type;
}
