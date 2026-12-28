<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SendRequestSchema;

use \Psr\Http\Message\UploadedFileInterface;
use \TypedArray\TypedCollection;

final class Attachment extends TypedCollection
{
    protected string|UploadedFileInterface $type;
}
