<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\{
    N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0CallButton,
    N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0PostbackButton,
    N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UrlButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ButtonFacebookTemplatePayloadButtons extends TypedCollection
{
    #[Discriminator('type', ['CALL' => N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0CallButton::class, 'POSTBACK' => N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0PostbackButton::class, 'URL' => N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UrlButton::class])]
    protected N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0CallButton|N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0PostbackButton|N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UrlButton $type;
}
