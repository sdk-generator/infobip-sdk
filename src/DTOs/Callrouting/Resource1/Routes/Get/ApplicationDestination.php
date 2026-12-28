<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Callrouting\Resource1\Routes\Get;

use \InfobipSDK\Collections\AllowedTimeWindowArray;
use \InfobipSDK\DTOs\{CallsApplication, InfobipApplication};
use \InfobipSDK\Enums\Callrouting\Resource1\Routes\Get\DestinationType;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApplicationDestination extends DTO
{
    #[Format('int32'), Range(min: 1, max: 100)]
    public int $priority;

    #[Required]
    public DestinationType $type;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $weight;

    public AllowedTimeWindowArray $allowedTimeWindows;

    #[Discriminator('type', ['CALLS_APPLICATION' => CallsApplication::class, 'INFOBIP_APPLICATION' => InfobipApplication::class]), Required]
    public CallsApplication|InfobipApplication $value;
}
