<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TemplateFileApiResponse extends DTO
{
    public string $contentType;

    public string $fileExtension;

    public string $fileName;

    public int $fileSize;

    public string $id;

    public string $publicLink;

    public string $thumbLink;

    public string $uploadedAt;
}
