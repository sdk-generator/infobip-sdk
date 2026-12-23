<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateButtonContent;
use \TypedArray\TypedCollection;

final class TemplateDataContentButtons extends TypedCollection
{
    protected TemplateButtonContent $type;
}
