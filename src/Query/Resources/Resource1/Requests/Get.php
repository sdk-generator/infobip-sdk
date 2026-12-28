<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Resources\Resource1\Requests;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\Resources\Resource1\Requests\Get\Query\{Status, Type};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $applicationId;

    public Strings $countryCode;

    public Strings $entityId;

    public Strings $id;

    #[Format('int32')]
    public int $page;

    public string $senderNameLike;

    #[Format('int32')]
    public int $size;

    public Strings $sort;

    public Status $status;

    public Type $type;
}
