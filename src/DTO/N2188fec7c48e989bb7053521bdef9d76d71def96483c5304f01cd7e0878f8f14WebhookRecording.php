<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebhookRecordingCallRecordings,
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebhookRecordingComposedFiles
};
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebhookRecording extends DTO
{
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebhookRecordingCallRecordings $callRecordings;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebhookRecordingComposedFiles $composedFiles;
}
