<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \Psr\Http\Message\UploadedFileInterface;
use \TypedArray\TypedCollection;

final class SendRequestSchemaInlineImage extends TypedCollection
{
    protected string|UploadedFileInterface $type;
}
