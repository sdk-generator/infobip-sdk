<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveRowContentArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveListSectionContent extends DTO
{
    #[Required, Length(min: 1)]
    public InteractiveRowContentArray $rows;

    #[Length(min: 0, max: 24)]
    public string $title;
}
