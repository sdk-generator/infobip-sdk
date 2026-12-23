<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingCallRecordings,
    N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingComposedFiles
};
use \SDKRuntime\Models\DTO;

final class N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102Recording extends DTO
{
    public N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingCallRecordings $callRecordings;

    public N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingComposedFiles $composedFiles;
}
