<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsUnificationMessageDestinations;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MmsUnificationMessage extends DTO
{
    #[Required]
    public MmsOutboundContent2 $content;

    #[Required, Items(min: 1)]
    public MmsUnificationMessageDestinations $destinations;

    public MmsUnificationMessageOptions $options;

    public string $sender;

    public Webhooks11 $webhooks;
}
