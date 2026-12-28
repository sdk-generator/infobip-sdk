<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class FormatAwareMobileIdentityEvents extends DTO
{
    #[Wire('event')]
    public const string EVENT = 'SILENT_VERIFICATION';

    #[Required]
    public string $format;
}
