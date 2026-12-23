<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\DkimKeyLength;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1AddDomainRequest extends DTO
{
    public string $applicationId;

    #[Format('int32')]
    public DkimKeyLength $dkimKeyLength;

    #[Required, Length(min: 0, max: 100)]
    public string $domainName;

    public string $entityId;

    #[Required, Range(min: 1)]
    public int $targetedDailyTraffic;
}
