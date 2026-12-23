<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Request\QueryParams;

final class GetWhatsappSendersQualityQuery extends QueryParams
{
    #[Required, Items(min: 1, max: 100)]
    public Strings $senders;
}
