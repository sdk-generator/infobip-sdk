<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\ConversationsDestination\Destination;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CallLink extends DTO
{
    public string $callLinkConfigId;

    public StringMap $customData;

    #[Required]
    public Destination $destination;

    public string $displayName;

    public string $id;

    #[Required, Pattern('^[\\p{L}\\p{N}\\-_+=/.]{3,64}$')]
    public string $identity;

    public bool $showIdentity;

    public string $url;

    public ValidityWindow $validityWindow;
}
