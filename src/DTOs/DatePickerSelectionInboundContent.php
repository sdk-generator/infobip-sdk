<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FormSelectionInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DatePickerSelectionInboundContent extends DTO
{
    #[Required]
    public FormSelectionInboundContentType $type;

    #[Required]
    public DatePickerSelectionItemInboundContent $item;

    #[Required, Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Required, Length(min: 1)]
    public string $subtitle;
}
