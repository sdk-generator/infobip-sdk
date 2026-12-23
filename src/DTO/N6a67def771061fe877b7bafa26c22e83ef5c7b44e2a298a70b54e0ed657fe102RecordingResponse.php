<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingResponse extends DTO
{
    #[Discriminator('type', ['WEBRTC' => N5305ca722d832817d411146f95eba84c3530f174d0fd6b1f72c09c5c2fbb1063WebrtcApplication::class])]
    public N5305ca722d832817d411146f95eba84c3530f174d0fd6b1f72c09c5c2fbb1063WebrtcApplication $application;

    public N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102Recording $recording;
}
