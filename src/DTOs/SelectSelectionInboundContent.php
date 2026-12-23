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

    public FormSelectionItemInboundContent $item;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Length(min: 1)]
    public string $subtitle;
}
