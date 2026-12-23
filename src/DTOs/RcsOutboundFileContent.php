<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsOutboundFileContentSuggestions;
use \InfobipSDK\Enums\RcsOutboundMessageContentType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundFileContent extends DTO
{
    #[Required]
    public ResourceSchema $file;

    #[Items(min: 0, max: 11)]
    public RcsOutboundFileContentSuggestions $suggestions;

    public Resource $thumbnail;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
