<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ImagemapActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UriImagemapAction extends DTO
{
    #[Required]
    public ImagemapActionType $type;

    #[Required]
    public Area $area;

    #[Required, Length(min: 0, max: 1000)]
    public string $linkUri;
}
