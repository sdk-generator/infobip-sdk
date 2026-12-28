<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Whatsapp\Resource1\Templates\Get\Query;

use \InfobipSDK\Enums\TemplateUpdatePushEvent\Language as TemplateUpdatePushEventLanguage;
use \TypedArray\TypedCollection;

final class Language extends TypedCollection
{
    protected TemplateUpdatePushEventLanguage $type;
}
