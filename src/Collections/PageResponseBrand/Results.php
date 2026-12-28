<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PageResponseBrand;

use \InfobipSDK\DTOs\{GovernmentBrand, NonProfitBrand, PrivateCompanyBrand, PublicCompanyBrand, TollFreeBrand};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    #[Discriminator('type', ['TENDLC_GOVERNMENT' => GovernmentBrand::class, 'TENDLC_NON_PROFIT' => NonProfitBrand::class, 'TENDLC_PRIVATE_COMPANY' => PrivateCompanyBrand::class, 'TENDLC_PUBLIC_COMPANY' => PublicCompanyBrand::class, 'TOLL_FREE_NUMBER' => TollFreeBrand::class])]
    protected GovernmentBrand|NonProfitBrand|PrivateCompanyBrand|PublicCompanyBrand|TollFreeBrand $type;
}
