<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MultiSelectSelectionInboundContentItems;
use \InfobipSDK\Enums\FormSelectionInboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MultiSelectSelectionInboundContent extends DTO
{
    #[Required]
    public FormSelectionInboundContentType $type;

    #[Items(min: 1, max: 2147483647)]
    public MultiSelectSelectionInboundContentItems $items;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Length(min: 1)]
    public string $subtitle;
}
