<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\NewTemplateCategory;
use \TypedArray\TypedCollection;

final class GetAccountWhatsappTemplatesQueryCategory extends TypedCollection
{
    protected NewTemplateCategory $type;
}
