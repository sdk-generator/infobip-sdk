<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RatingItems;
use \InfobipSDK\Enums\RatingOption;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Rating extends DTO
{
    #[Required]
    public RatingItems $items;

    public RatingOption $option;
}
