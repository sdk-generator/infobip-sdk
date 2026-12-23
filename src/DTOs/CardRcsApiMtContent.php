<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CardRcsApiMtContentSuggestions;
use \InfobipSDK\Enums\{Alignment2, FreeFormRcsApiMtContentType, Orientation};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class CardRcsApiMtContent extends DTO
{
    public FreeFormRcsApiMtContentType $type;

    public Alignment2 $alignment;

    public CardContent2 $content;

    public Orientation $orientation;

    #[Items(min: 0, max: 10)]
    public CardRcsApiMtContentSuggestions $suggestions;
}
