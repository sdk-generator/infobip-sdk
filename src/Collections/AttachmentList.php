<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Email\Resource1\Templates\Post\Attachment;
use \TypedArray\TypedCollection;

final class AttachmentList extends TypedCollection
{
    protected Attachment $type;
}
