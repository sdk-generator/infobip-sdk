<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Whatsapp\Resource1\Templates\Get\QueryLanguage;
use \TypedArray\TypedCollection;

final class GetAccountWhatsappTemplatesQueryLanguage extends TypedCollection
{
    protected QueryLanguage $type;
}
