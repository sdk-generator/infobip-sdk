<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Attachment;
use \TypedArray\TypedCollection;

final class EmailTemplateAttachments extends TypedCollection
{
    protected Attachment $type;
}
