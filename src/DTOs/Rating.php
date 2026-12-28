<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RatingItemArray;
use \InfobipSDK\Enums\RatingOption;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Rating extends DTO
{
    #[Required]
    public RatingItemArray $items;

    public RatingOption $option;
}
