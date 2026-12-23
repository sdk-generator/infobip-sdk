<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApplicationDestination2AllowedTimeWindows;
use \InfobipSDK\Enums\DestinationType2;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApplicationDestination2 extends DTO
{
    #[Format('int32'), Range(min: 1, max: 100)]
    public int $priority;

    #[Required]
    public DestinationType2 $type;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $weight;

    public ApplicationDestination2AllowedTimeWindows $allowedTimeWindows;

    #[Discriminator('type', ['CALLS_APPLICATION' => CallsApplication::class, 'INFOBIP_APPLICATION' => InfobipApplication::class])]
    public CallsApplication|InfobipApplication $value;
}
