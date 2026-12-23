<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Video extends DTO
{
    public Area $area;

    public ExternalLink $externalLink;

    #[Length(min: 0, max: 1000)]
    public string $originalContentUrl;

    #[Length(min: 0, max: 1000)]
    public string $previewImageUrl;
}
