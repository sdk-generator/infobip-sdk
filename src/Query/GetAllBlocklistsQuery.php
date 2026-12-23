<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{SourceType, ViewableChannel};
use \SDKRuntime\Attributes\{Length, Range};
use \SDKRuntime\Request\QueryParams;

final class GetAllBlocklistsQuery extends QueryParams
{
    public string $accountKey;

    #[Length(min: 1, max: 255)]
    public string $campaign;

    public ViewableChannel $channel;

    public string $createdDateFrom;

    public string $createdDateTo;

    #[Length(min: 1, max: 255)]
    public string $destination;

    public bool $getAllAccountKeysBlocklists;

    #[Range(min: 0)]
    public int $page;

    #[Length(min: 1, max: 255)]
    public string $sender;

    #[Range(min: 1, max: 1000)]
    public int $size;

    public SourceType $sourceType;
}
