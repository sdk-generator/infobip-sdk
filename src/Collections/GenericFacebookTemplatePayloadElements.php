<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\GenericTemplateElement;
use \TypedArray\TypedCollection;

final class GenericFacebookTemplatePayloadElements extends TypedCollection
{
    protected GenericTemplateElement $type;
}
