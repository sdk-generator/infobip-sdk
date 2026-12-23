<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ApiRelativeTimeRange;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class SearchPersonMemoriesApiRequest extends DTO
{
    public string $from;

    #[Discriminator('type', ['PERSON_ID' => ApiPersonIdIdentifier::class]), Required]
    public ApiPersonIdIdentifier $identifier;

    #[Format('int32'), Range(min: 1, max: 50)]
    public int $maxResults;

    #[Required, Length(min: 0, max: 1000)]
    public string $query;

    public ApiRelativeTimeRange $relativeTimeRange;

    public string $to;
}
