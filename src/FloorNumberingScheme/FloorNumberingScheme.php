<?php declare(strict_types=1);

namespace PrinsFrank\Standards\FloorNumberingScheme;

use PrinsFrank\Standards\Country\CountryAlpha2;
use PrinsFrank\Standards\Country\CountryAlpha3;
use PrinsFrank\Standards\Country\CountryName;
use PrinsFrank\Standards\Country\CountryNumeric;

/**
 * @manually-updated
 *
 * @no-official-source
 */
enum FloorNumberingScheme: int {
    case GroundLevelIsFloor0 = 0;
    case GroundLevelIsFloor1 = 1;

    /** @return list<self> */
    public static function forCountry(CountryAlpha2|CountryAlpha3|CountryName|CountryNumeric $country): array {
        if ($country instanceof CountryAlpha2 === false) {
            $country = $country->toCountryAlpha2();
        }

        return match ($country) {
            CountryAlpha2::Antarctica,
            CountryAlpha2::Indonesia,
            CountryAlpha2::Philippines,
            CountryAlpha2::Viet_Nam => [self::GroundLevelIsFloor0, self::GroundLevelIsFloor1],
            CountryAlpha2::Armenia,
            CountryAlpha2::Azerbaijan,
            CountryAlpha2::Belarus,
            CountryAlpha2::Canada,
            CountryAlpha2::Chile,
            CountryAlpha2::China,
            CountryAlpha2::Colombia,
            CountryAlpha2::Cuba,
            CountryAlpha2::Dominican_Republic,
            CountryAlpha2::Ecuador,
            CountryAlpha2::Estonia,
            CountryAlpha2::Finland,
            CountryAlpha2::Greenland,
            CountryAlpha2::Guatemala,
            CountryAlpha2::Honduras,
            CountryAlpha2::Iceland,
            CountryAlpha2::Japan,
            CountryAlpha2::Kazakhstan,
            CountryAlpha2::Korea_Democratic_Peoples_Republic,
            CountryAlpha2::Korea_Republic,
            CountryAlpha2::Kyrgyzstan,
            CountryAlpha2::Latvia,
            CountryAlpha2::Liberia,
            CountryAlpha2::Lithuania,
            CountryAlpha2::Moldova,
            CountryAlpha2::Mongolia,
            CountryAlpha2::Nicaragua,
            CountryAlpha2::Norway,
            CountryAlpha2::Panama,
            CountryAlpha2::Peru,
            CountryAlpha2::Puerto_Rico,
            CountryAlpha2::Russian_Federation,
            CountryAlpha2::Svalbard_Jan_Mayen,
            CountryAlpha2::Taiwan_Province_of_China,
            CountryAlpha2::Tajikistan,
            CountryAlpha2::Turkmenistan,
            CountryAlpha2::Ukraine,
            CountryAlpha2::United_States_of_America,
            CountryAlpha2::Uzbekistan,
            CountryAlpha2::Virgin_Islands_British,
            CountryAlpha2::Virgin_Islands_U_S => [self::GroundLevelIsFloor1],
            default => [self::GroundLevelIsFloor0],
        };
    }
}
