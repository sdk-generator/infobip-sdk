<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Attachment;
use \TypedArray\TypedCollection;

final class EmailTemplateAttachments extends TypedCollection
{
    protected Attachment $type;
}
