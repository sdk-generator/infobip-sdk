<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbResponseEnvelopeMessageResponse5827304c867891b3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbResponseEnvelopeMessageResponse662462e207e90b95 extends DTO
{
    public string $bulkId;

    #[Required]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbResponseEnvelopeMessageResponse5827304c867891b3 $messages;
}
