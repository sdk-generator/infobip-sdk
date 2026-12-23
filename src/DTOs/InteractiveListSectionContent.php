<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveListSectionContentRows;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveListSectionContent extends DTO
{
    #[Required, Items(min: 1)]
    public InteractiveListSectionContentRows $rows;

    #[Length(min: 0, max: 24)]
    public string $title;
}
