<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cDeleteFactsApiRequest extends DTO
{
    #[Required]
    public Strings $ids;
}
