<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, RequestOnly, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"definitionIdList":{"uniqueItems":true}}}')]
final class A1a8ff0e2d4e8815c87f131be18d5198cdc635a778df6b963f0f0a4b59822f94ExportRequestBody extends DTO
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
