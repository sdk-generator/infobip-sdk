<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mms;

use \SDKRuntime\Models\DTO;

final class UploadBinaryResult extends DTO
{
    public string $uploadedContentId;
}
