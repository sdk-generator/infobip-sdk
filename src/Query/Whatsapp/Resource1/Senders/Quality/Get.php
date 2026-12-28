<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Whatsapp\Resource1\Senders\Quality;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required, Length(min: 1, max: 100)]
    public Strings $senders;
}
