<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsOutboundFileContent\Suggestions;
use \InfobipSDK\Enums\RcsOutboundMessageContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsOutboundFileContent extends DTO
{
    #[Required]
    public ResourceSchema $file;

    #[Length(min: 0, max: 11)]
    public Suggestions $suggestions;

    public Resource $thumbnail;

    #[Required]
    public RcsOutboundMessageContentType $type;
}
