<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TemplateTagApiResponse;
use \TypedArray\TypedCollection;

final class TemplateApiResponseTags extends TypedCollection
{
    protected TemplateTagApiResponse $type;
}
