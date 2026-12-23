<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{FormStatus, FormType2};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetFormsQuery extends QueryParams
{
    public FormStatus $formStatus;

    public FormType2 $formType;

    #[Format('int32')]
    public int $limit;

    #[Format('int32')]
    public int $offset;
}
