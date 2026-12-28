<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsUnificationMessage\Destinations;
use \InfobipSDK\DTOs\MmsUnificationLogMmsOutboundContent\MmsOutboundContent;
use \InfobipSDK\DTOs\MmsUnificationMessage\Webhooks;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsUnificationMessage extends DTO
{
    #[Required]
    public MmsOutboundContent $content;

    #[Required, Length(min: 1)]
    public Destinations $destinations;

    public MmsUnificationMessageOptions $options;

    public string $sender;

    public Webhooks $webhooks;
}
