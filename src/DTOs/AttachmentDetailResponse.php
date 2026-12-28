<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ContentScope;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttachmentDetailResponse extends DTO
{
    #[Required]
    public string $contentType;

    #[Required]
    public string $downloadPublicUrl;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    public string $publicContentUrl;

    #[Required]
    public ContentScope $scope;

    #[Required]
    public int $sizeInBytes;
}
