<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MediaTemplateButtonContent;
use \TypedArray\TypedCollection;

final class MediaTemplateDataButtons extends TypedCollection
{
    protected MediaTemplateButtonContent $type;
}
