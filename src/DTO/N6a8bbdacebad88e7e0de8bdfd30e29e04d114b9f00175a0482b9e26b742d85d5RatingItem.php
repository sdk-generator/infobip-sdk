<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5RatingItem extends DTO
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
