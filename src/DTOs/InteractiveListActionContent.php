<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveListActionContentSections;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveListActionContent extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public InteractiveListActionContentSections $sections;

    #[Required, Length(min: 1, max: 20)]
    public string $title;
}
