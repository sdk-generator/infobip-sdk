<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class GetBrandMessageTemplateQuery extends QueryParams
{
    #[Length(min: 1, max: 40)]
    public string $sender;

    #[Length(min: 1, max: 40)]
    public string $senderGroup;

    #[Required, Length(min: 1, max: 50)]
    public string $templateCode;
}
