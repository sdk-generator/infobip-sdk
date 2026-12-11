<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * User gender
 *
 * Used by:
 * - 0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8.PushApiGender
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.Gender
 * - 41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2.PersonGenderV3
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.Gender
 * - 900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0.IamGender
 * - bd4ede8ed45be5abed1981f01dd3d5e59730966bed7e4695994e920454030b86.IamGender
 * - c458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7.RinglessVoicemailVoiceGender
 * - d76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91c.PersonGenderV3
 */
enum PushApiGenderEnum: string
{
    case FEMALE = 'FEMALE';
    case MALE = 'MALE';
}
