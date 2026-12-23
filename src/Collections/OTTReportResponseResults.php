<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{InboundMessageData, MoReport, SimpleReport};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class OTTReportResponseResults extends TypedCollection
{
    #[Discriminator('integrationType', ['FACEBOOK' => SimpleReport::class, 'VIBER' => MoReport::class, 'WHATSAPP' => InboundMessageData::class])]
    protected InboundMessageData|MoReport|SimpleReport $type;
}
