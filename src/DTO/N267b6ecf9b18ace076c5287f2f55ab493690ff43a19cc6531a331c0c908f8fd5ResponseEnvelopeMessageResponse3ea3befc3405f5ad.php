<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ResponseEnvelopeMessageResponse4b33e18f5f0c28f9;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ResponseEnvelopeMessageResponse3ea3befc3405f5ad extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ResponseEnvelopeMessageResponse4b33e18f5f0c28f9 $messages;
}
