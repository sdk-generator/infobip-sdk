<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    D76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91cSegmentUpdateDtoEvents, ValueMap
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class D76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91cSegmentUpdateDto extends DTO
{
    public string $description;

    public D76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91cSegmentUpdateDtoEvents $events;

    #[Required]
    public string $name;

    public ValueMap $query;
}
