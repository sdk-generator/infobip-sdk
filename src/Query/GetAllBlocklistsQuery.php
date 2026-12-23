<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{
    N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33SourceType,
    N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33ViewableChannel
};
use \SDKRuntime\Attributes\{Length, Range};
use \SDKRuntime\Request\QueryParams;

final class GetAllBlocklistsQuery extends QueryParams
{
    public string $accountKey;

    #[Length(min: 1, max: 255)]
    public string $campaign;

    public N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33ViewableChannel $channel;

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

    public N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33SourceType $sourceType;
}
