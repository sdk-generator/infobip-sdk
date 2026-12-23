<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    A8c993b4bcabd2960dfaf3986394e0fe85cd1c09dc98b0a81b51403a00c8f97cPublicDialogRecordingCallRecordings,
    A8c993b4bcabd2960dfaf3986394e0fe85cd1c09dc98b0a81b51403a00c8f97cPublicDialogRecordingComposedFiles
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class A8c993b4bcabd2960dfaf3986394e0fe85cd1c09dc98b0a81b51403a00c8f97cPublicDialogRecording extends DTO
{
    public A8c993b4bcabd2960dfaf3986394e0fe85cd1c09dc98b0a81b51403a00c8f97cPublicDialogRecordingCallRecordings $callRecordings;

    public string $callsConfigurationId;

    public A8c993b4bcabd2960dfaf3986394e0fe85cd1c09dc98b0a81b51403a00c8f97cPublicDialogRecordingComposedFiles $composedFiles;

    #[Length(max: 128)]
    public string $dialogId;

    public string $endTime;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;

    public string $startTime;
}
