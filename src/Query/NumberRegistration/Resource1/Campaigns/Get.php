<?php
declare(strict_types=1);

namespace InfobipSDK\Query\NumberRegistration\Resource1\Campaigns;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public Strings $brandId;

    public string $entityId;

    public Strings $id;

    public string $nameLike;

    public Strings $number;

    #[Format('int32')]
    public int $page;

    public Strings $referenceId;

    #[Format('int32')]
    public int $size;

    public Strings $sort;

    public Strings $stage;

    public Strings $type;
}
