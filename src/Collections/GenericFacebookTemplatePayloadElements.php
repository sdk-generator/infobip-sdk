<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\GenericTemplateElement;
use \TypedArray\TypedCollection;

final class GenericFacebookTemplatePayloadElements extends TypedCollection
{
    protected GenericTemplateElement $type;
}
