<?php

namespace Tests\Unit;

use App\Services\VoiceTranscriptParser;
use Tests\TestCase;

// TC-EXP-02 & AK-03: Pengujian Parser Transkripsi Suara (Web Speech API Simulator)
class VoiceTranscriptParserTest extends TestCase
{
    protected VoiceTranscriptParser $parser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->parser = new VoiceTranscriptParser();
    }

    /**
     * TC-VOI-01: Fixture Voice Logger KF-015
     * "Beli gas melon tiga puluh ribu rupiah" -> Kategori "Gas Elpiji", Nominal 30000
     */
    public function test_parse_fixture_gas_melon(): void
    {
        $transcript = "Beli gas melon tiga puluh ribu rupiah";
        $result = $this->parser->parse($transcript);

        $this->assertEquals('Gas Elpiji', $result['kategori']);
        $this->assertEquals('30000', $result['nominal']);
        $this->assertTrue($result['is_parsed']);
    }

    /**
     * TC-VOI-02: Format Angka Singkatan "Beli bensin 25k" -> Bensin/Transport, 25000
     */
    public function test_parse_bensin_with_k_suffix(): void
    {
        $result = $this->parser->parse("Beli bensin 25k buat kurir");

        $this->assertEquals('Bensin/Transport', $result['kategori']);
        $this->assertEquals('25000', $result['nominal']);
    }

    /**
     * TC-VOI-03: Format Kata Campuran "Beli minyak goreng dua ratus lima puluh ribu rupiah"
     */
    public function test_parse_kitchen_ingredients_hundreds_of_thousands(): void
    {
        $result = $this->parser->parse("Beli minyak goreng dua ratus lima puluh ribu rupiah");

        $this->assertEquals('Bahan Dapur', $result['kategori']);
        $this->assertEquals('250000', $result['nominal']);
    }

    /**
     * TC-VOI-04: Kategori Tidak Cocok Menghasilkan "Lain-lain" (ERR-VOI-05)
     */
    public function test_parse_unknown_category_defaults_to_lain_lain(): void
    {
        $result = $this->parser->parse("Bayar iuran kebersihan desa lima puluh ribu");

        $this->assertEquals('Lain-lain', $result['kategori']);
        $this->assertEquals('50000', $result['nominal']);
    }
}
