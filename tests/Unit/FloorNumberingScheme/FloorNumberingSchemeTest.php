<?php declare(strict_types=1);

namespace PrinsFrank\Standards\Tests\Unit\FloorNumberingScheme;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use PrinsFrank\Standards\Country\CountryAlpha2;
use PrinsFrank\Standards\Country\CountryAlpha3;
use PrinsFrank\Standards\Country\CountryName;
use PrinsFrank\Standards\Country\CountryNumeric;
use PrinsFrank\Standards\FloorNumberingScheme\FloorNumberingScheme;

#[CoversClass(FloorNumberingScheme::class)]
class FloorNumberingSchemeTest extends TestCase {
    public function testForCountryAlpha2(): void {
        foreach (CountryAlpha2::cases() as $countryAlpha2) {
            FloorNumberingScheme::forCountry($countryAlpha2);
        }
    }

    public function testForCountryAlpha3(): void {
        foreach (CountryAlpha3::cases() as $countryAlpha3) {
            FloorNumberingScheme::forCountry($countryAlpha3);
        }
    }

    public function testForCountryNumeric(): void {
        foreach (CountryNumeric::cases() as $countryNumeric) {
            FloorNumberingScheme::forCountry($countryNumeric);
        }
    }

    public function testForCountryName(): void {
        foreach (CountryName::cases() as $countryName) {
            FloorNumberingScheme::forCountry($countryName);
        }
    }
}
