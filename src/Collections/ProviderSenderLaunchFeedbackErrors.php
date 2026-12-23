<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ProviderSenderLaunchRejectionError;
use \TypedArray\TypedCollection;

final class ProviderSenderLaunchFeedbackErrors extends TypedCollection
{
    protected ProviderSenderLaunchRejectionError $type;
}
