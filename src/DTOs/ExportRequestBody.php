<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class ExportRequestBody extends DTO
{
    #[RequestOnly, Required]
    public string $bucket;

    #[RequestOnly, Length(max: 200)]
    public Strings $definitionIdList;

    #[RequestOnly]
    public string $directoryPath;

    #[RequestOnly, Required]
    public string $endTime;

    #[RequestOnly]
    public bool $enrichWithMomentsInfo;

    #[RequestOnly, Required]
    public string $region;

    #[RequestOnly, Required]
    public string $roleArn;

    #[RequestOnly, Required]
    public string $startTime;
}
