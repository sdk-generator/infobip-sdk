<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CardRcsApiMtContent\Suggestions;
use \InfobipSDK\DTOs\Ott\Rcs\Resource1\Message\Post\CardContent;
use \InfobipSDK\Enums\{FreeFormRcsApiMtContentType, Orientation, OttAlignment};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CardRcsApiMtContent extends DTO
{
    #[Required]
    public FreeFormRcsApiMtContentType $type;

    #[Required]
    public OttAlignment $alignment;

    #[Required]
    public CardContent $content;

    #[Required]
    public Orientation $orientation;

    #[Length(min: 0, max: 10)]
    public Suggestions $suggestions;
}
