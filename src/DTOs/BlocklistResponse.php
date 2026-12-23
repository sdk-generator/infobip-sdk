<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{SourceType, ViewableChannel};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlocklistResponse extends DTO
{
    #[Required]
    public string $accountKey;

    public string $campaign;

    public ViewableChannel $channel;

    #[Required]
    public string $createdDate;

    #[Required]
    public string $destination;

    public string $sender;

    #[Required]
    public SourceType $sourceType;
}
