<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Email\Resource1\Templates\Post;

use \InfobipSDK\DTOs\Email\Resource1\Templates\Post\Attachment;
use \TypedArray\TypedCollection;

final class AttachmentArray extends TypedCollection
{
    protected Attachment $type;
}
