<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactPageApiResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactPageApiResponse extends DTO
{
    #[Required]
    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPageInfo $paging;

    #[Required]
    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactPageApiResponseResults $results;
}
