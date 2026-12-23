<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\{
    N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99InboundMessageData,
    N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4SimpleReport,
    N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aeceMoReport
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4OttReportResponseResults extends TypedCollection
{
    #[Discriminator('integrationType', ['FACEBOOK' => N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4SimpleReport::class, 'VIBER' => N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aeceMoReport::class, 'WHATSAPP' => N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99InboundMessageData::class])]
    protected N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99InboundMessageData|N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aeceMoReport|N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4SimpleReport $type;
}
