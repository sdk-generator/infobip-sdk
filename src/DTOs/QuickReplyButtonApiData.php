<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type26;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class QuickReplyButtonApiData extends DTO
{
    public Type26 $type;

    #[Length(min: 0, max: 25)]
    public string $text;
}
