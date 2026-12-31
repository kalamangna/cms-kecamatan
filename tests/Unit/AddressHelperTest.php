<?php

namespace Tests\Unit;

use App\Helpers\AddressHelper;
use PHPUnit\Framework\TestCase;

class AddressHelperTest extends TestCase
{
    public function test_format_short_joins_address_and_postal_code(): void
    {
        $result = AddressHelper::formatShort([
            'village_address' => ' Jalan Poros Kecamatan No. 1 ',
            'village_postal_code' => ' 92654 ',
        ]);

        $this->assertSame('Jalan Poros Kecamatan No. 1, Kode Pos 92654', $result);
    }

    public function test_format_short_handles_missing_address_or_postal_code(): void
    {
        $this->assertSame('Kode Pos 92654', AddressHelper::formatShort([
            'village_address' => '   ',
            'village_postal_code' => '92654',
        ]));

        $this->assertSame('', AddressHelper::formatShort([]));
    }

    public function test_format_region_normalizes_kecamatan_prefixes_and_appends_postal_code(): void
    {
        $result = AddressHelper::formatRegion([
            'village_name' => 'Bulupoddo',
            'regency_name' => 'Kabupaten Sinjai',
            'village_postal_code' => '92654',
        ]);

        $this->assertSame('Kec. Bulupoddo, Kab. Sinjai 92654', $result);
    }

    public function test_format_region_falls_back_to_district_name_and_preserves_kota(): void
    {
        $result = AddressHelper::formatRegion([
            'village_name' => '',
            'district_name' => 'Kecamatan Panakkukang',
            'regency_name' => 'Kota Makassar',
            'village_postal_code' => '90231',
        ]);

        $this->assertSame('Kec. Panakkukang, Kota Makassar 90231', $result);
    }

    public function test_format_region_falls_back_to_postal_code_label_without_regency(): void
    {
        $result = AddressHelper::formatRegion([
            'village_name' => 'Bulupoddo',
            'village_postal_code' => '92654',
        ]);

        $this->assertSame('Kec. Bulupoddo, Kode Pos 92654', $result);
    }
}
