<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TemplateFileApiResponse;
use \TypedArray\TypedCollection;

final class TemplateApiResponseAttachments extends TypedCollection
{
    protected TemplateFileApiResponse $type;
}
