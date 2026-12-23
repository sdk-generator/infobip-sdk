<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8ApplicationDestinationAllowedTimeWindows;
use \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DestinationType;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8ApplicationDestination extends DTO
{
    #[Format('int32'), Range(min: 1, max: 100)]
    public int $priority;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DestinationType $type;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $weight;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8ApplicationDestinationAllowedTimeWindows $allowedTimeWindows;

    #[Discriminator('type', ['CALLS_APPLICATION' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallsApplication::class, 'INFOBIP_APPLICATION' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8InfobipApplication::class])]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallsApplication|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8InfobipApplication $value;
}
