<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{FormType, N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormStatus};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetFormsQuery extends QueryParams
{
    public N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormStatus $formStatus;

    public FormType $formType;

    #[Format('int32')]
    public int $limit;

    #[Format('int32')]
    public int $offset;
}
