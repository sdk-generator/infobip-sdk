<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AddDomainRequestDkimKeyLength;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class AddDomainRequest extends DTO
{
    public string $applicationId;

    #[Format('int32')]
    public AddDomainRequestDkimKeyLength $dkimKeyLength;

    #[Required, Length(min: 0, max: 100)]
    public string $domainName;

    public string $entityId;

    #[Required, Range(min: 1)]
    public int $targetedDailyTraffic;
}
