<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Ae8a6eecccfb565f1840ac10e7bfb960a35d1e256ae31abf1bdea45a1d2f5557CallLink extends DTO
{
    public string $callLinkConfigId;

    public StringMap $customData;

    #[Required]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Destination $destination;

    public string $displayName;

    public string $id;

    #[Required, Pattern('^[\\p{L}\\p{N}\\-_+=/.]{3,64}$')]
    public string $identity;

    public bool $showIdentity;

    public string $url;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ValidityWindow $validityWindow;
}
