<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractiveMultiProductSectionContentArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveMultiProductActionContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $catalogId;

    #[Required, Length(min: 1, max: 10)]
    public InteractiveMultiProductSectionContentArray $sections;
}
