<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RatingItem extends DTO
{
    #[Items(min: 1, max: 5)]
    public Strings $answers;

    #[Required, Length(min: 1, max: 200)]
    public string $description;

    #[Length(min: 0, max: 100)]
    public string $question;

    #[Required, Pattern('^[1-5]$')]
    public string $rate;

    #[Required, Length(min: 1, max: 100)]
    public string $thanks;

    #[Required, Length(min: 1, max: 50)]
    public string $title;
}
