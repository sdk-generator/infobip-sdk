<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AttachmentList;

use \InfobipSDK\DTOs\AttachmentList\Attachment;
use \TypedArray\TypedCollection;

final class AttachmentArray extends TypedCollection
{
    protected Attachment $type;
}
