<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcResponseAsyncResults;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcResponseAsync extends DTO
{
    public string $bulkId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcResponseAsyncResults $results;
}
