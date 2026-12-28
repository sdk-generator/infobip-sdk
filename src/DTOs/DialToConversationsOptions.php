<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\TagIdentifierType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DialToConversationsOptions extends DTO
{
    public TagIdentifierType $tagIdentifierType;

    #[Required]
    public Strings $tags;
}
