<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Person's type, default type is CUSTOMER.
 *
 * Used by:
 * - 41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2.PersonTypeV3
 * - 900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0.PublicIamTypeV2
 * - a8ed60f1ed4abc0dfe4d5460edd3205f89585f2cd4b436e4d83a1231d28c264c.IamTypeV2
 * - d76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91c.PersonTypeV3
 */
enum PersonTypeV3Enum: string
{
    case CUSTOMER = 'CUSTOMER';
    case LEAD = 'LEAD';
}
