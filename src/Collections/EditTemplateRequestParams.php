<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateParameter;
use \TypedArray\TypedCollection;

final class EditTemplateRequestParams extends TypedCollection
{
    protected TemplateParameter $type;
}
