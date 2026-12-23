<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class N73e6f414ccb2e1e41274c061b50cf5765f69b642a3e0cca54b0248eb3baf086dRecordingResponse extends DTO
{
    #[Discriminator('type', ['CALL_LINK' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CallLinkApplication::class]), Required]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CallLinkApplication $application;

    #[Required]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Recording $recording;
}
