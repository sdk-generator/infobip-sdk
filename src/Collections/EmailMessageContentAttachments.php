<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EmailMediaAttachment;
use \TypedArray\TypedCollection;

final class EmailMessageContentAttachments extends TypedCollection
{
    protected EmailMediaAttachment $type;
}
