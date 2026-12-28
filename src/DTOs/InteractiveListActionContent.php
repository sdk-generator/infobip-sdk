<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveListSectionContentArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveListActionContent extends DTO
{
    #[Required, Length(min: 1, max: 10)]
    public InteractiveListSectionContentArray $sections;

    #[Required, Length(min: 1, max: 20)]
    public string $title;
}
