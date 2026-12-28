<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FormSelectionInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SelectSelectionInboundContent extends DTO
{
    #[Required]
    public FormSelectionInboundContentType $type;

    #[Required]
    public FormSelectionItemInboundContent $item;

    #[Required, Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Required, Length(min: 1)]
    public string $subtitle;
}
