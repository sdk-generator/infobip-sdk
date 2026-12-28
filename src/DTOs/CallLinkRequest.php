<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\CallLink\Resource1\Links\Get\Destination;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CallLinkRequest extends DTO
{
    public string $callLinkConfigId;

    public StringMap $customData;

    #[Required]
    public Destination $destination;

    public string $displayName;

    #[Pattern('^[\\p{L}\\p{N}\\-_+=/.]{3,64}$')]
    public string $identity;

    public bool $showIdentity;

    public ValidityWindow $validityWindow;
}
