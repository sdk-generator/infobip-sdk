<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ResponseEnvelopeMessageResponse25ad7c6319060c9a;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ResponseEnvelopeMessageResponsed6c87048498428ba extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ResponseEnvelopeMessageResponse25ad7c6319060c9a $messages;
}
