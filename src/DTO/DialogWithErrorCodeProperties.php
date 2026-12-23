<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\DialogHangupSource;
use \SDKRuntime\Models\DTO;

final class DialogWithErrorCodeProperties extends DTO
{
    public Dialog $dialog;

    public ErrorCodeInfo $errorCode;

    public DialogHangupSource $hangupSource;
}
