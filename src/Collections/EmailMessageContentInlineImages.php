<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{EmailMediaBinaryImage, EmailMediaUploadedReference};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class EmailMessageContentInlineImages extends TypedCollection
{
    #[Discriminator('type', ['binary' => EmailMediaBinaryImage::class, 'uploadedReference' => EmailMediaUploadedReference::class])]
    protected EmailMediaBinaryImage|EmailMediaUploadedReference $type;
}
