<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateTagApiResponse;
use \TypedArray\TypedCollection;

final class TemplateTagApiResponseArray extends TypedCollection
{
    protected TemplateTagApiResponse $type;
}
