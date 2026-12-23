<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CardRcsApiMtContentSuggestions;
use \InfobipSDK\Enums\{
    FreeFormRcsApiMtContentType, MessagesApiMessageCardOptionsAlignmentEnum,
    MessagesApiMessageCardOptionsOrientationEnum
};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class CardRcsApiMtContent extends DTO
{
    public FreeFormRcsApiMtContentType $type;

    public MessagesApiMessageCardOptionsAlignmentEnum $alignment;

    public CardContent2 $content;

    public MessagesApiMessageCardOptionsOrientationEnum $orientation;

    #[Items(min: 0, max: 10)]
    public CardRcsApiMtContentSuggestions $suggestions;
}
