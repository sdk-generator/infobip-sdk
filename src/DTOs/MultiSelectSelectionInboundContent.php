<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormSelectionItemInboundContentArray;
use \InfobipSDK\Enums\FormSelectionInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MultiSelectSelectionInboundContent extends DTO
{
    #[Required]
    public FormSelectionInboundContentType $type;

    #[Required, Length(min: 1, max: 2147483647)]
    public FormSelectionItemInboundContentArray $items;

    #[Required, Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Required, Length(min: 1)]
    public string $subtitle;
}
