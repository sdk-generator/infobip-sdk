<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\File;
use \TypedArray\TypedCollection;

final class WebhookRecordingComposedFiles extends TypedCollection
{
    protected File $type;
}
