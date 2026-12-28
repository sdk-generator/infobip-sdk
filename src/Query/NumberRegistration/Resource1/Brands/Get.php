<?php
declare(strict_types=1);

namespace InfobipSDK\Query\NumberRegistration\Resource1\Brands;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public string $entityId;

    public Strings $id;

    public string $nameLike;

    #[Format('int32')]
    public int $page;

    public Strings $referenceId;

    #[Format('int32')]
    public int $size;

    public Strings $sort;

    public Strings $type;
}
