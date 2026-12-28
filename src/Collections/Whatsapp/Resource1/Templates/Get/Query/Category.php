<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Whatsapp\Resource1\Templates\Get\Query;

use \InfobipSDK\Enums\TemplateEditRequestCategory;
use \TypedArray\TypedCollection;

final class Category extends TypedCollection
{
    protected TemplateEditRequestCategory $type;
}
