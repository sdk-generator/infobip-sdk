<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\QuickReplyButtonApiDataType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class QuickReplyButtonApiData extends DTO
{
    public QuickReplyButtonApiDataType $type;

    #[Length(min: 0, max: 25)]
    public string $text;
}
