<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Forms\Resource1\Forms;

use \InfobipSDK\Enums\FormStatus;
use \InfobipSDK\Enums\Forms\Resource1\Forms\Get\QueryFormType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public FormStatus $formStatus;

    public QueryFormType $formType;

    #[Format('int32')]
    public int $limit;

    #[Format('int32')]
    public int $offset;
}
