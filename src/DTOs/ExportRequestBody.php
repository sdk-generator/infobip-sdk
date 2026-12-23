<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, RequestOnly, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"definitionIdList":{"uniqueItems":true}}}')]
final class ExportRequestBody extends DTO
{
    #[RequestOnly, Required]
    public string $bucket;

    #[RequestOnly, Items(max: 200)]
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
