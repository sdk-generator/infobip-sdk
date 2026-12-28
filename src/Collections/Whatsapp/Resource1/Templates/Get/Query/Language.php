<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Whatsapp\Resource1\Templates\Get\Query;

use \InfobipSDK\Enums\Whatsapp\Resource1\Senders\BySender\Templates\Get\Language as GetLanguage;
use \TypedArray\TypedCollection;

final class Language extends TypedCollection
{
    protected GetLanguage $type;
}
