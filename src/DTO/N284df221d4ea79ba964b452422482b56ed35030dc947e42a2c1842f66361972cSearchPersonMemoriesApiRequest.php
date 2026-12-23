<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cApiRelativeTimeRange;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cSearchPersonMemoriesApiRequest extends DTO
{
    public string $from;

    #[Discriminator('type', ['PERSON_ID' => N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cApiPersonIdIdentifier::class]), Required]
    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cApiPersonIdIdentifier $identifier;

    #[Format('int32'), Range(min: 1, max: 50)]
    public int $maxResults;

    #[Required, Length(min: 0, max: 1000)]
    public string $query;

    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cApiRelativeTimeRange $relativeTimeRange;

    public string $to;
}
