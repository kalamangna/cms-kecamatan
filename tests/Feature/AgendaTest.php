<?php

namespace Tests\Feature;

use App\Models\Agenda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_agenda_page_displays_only_published_agendas(): void
    {
        Agenda::create([
            'title' => 'Musrenbang Kecamatan 2027',
            'start_date' => now()->addDays(3)->toDateString(),
            'start_time' => '09:00',
            'location' => 'Aula Kantor Kecamatan',
            'organizer' => 'Pemerintah Kecamatan',
            'is_annual' => true,
            'is_published' => true,
        ]);

        Agenda::create([
            'title' => 'Rapat Internal Draft',
            'start_date' => now()->addDays(5)->toDateString(),
            'is_published' => false,
        ]);

        $response = $this->get('/agenda');

        $response->assertOk();
        $response->assertSee('Musrenbang Kecamatan 2027');
        $response->assertDontSee('Rapat Internal Draft');
    }

    public function test_ics_download_returns_valid_icalendar_for_published_agenda(): void
    {
        $agenda = Agenda::create([
            'title' => 'Rapat Koordinasi Kecamatan',
            'start_date' => '2026-12-20',
            'start_time' => '08:30',
            'end_time' => '11:00',
            'location' => 'Ruang Pola Kecamatan',
            'organizer' => 'Sekretariat Kecamatan',
            'is_published' => true,
        ]);

        $response = $this->get(route('agendas.ics', $agenda->slug));

        $response->assertOk();
        $this->assertStringContainsString('text/calendar', (string) $response->headers->get('Content-Type'));
        $response->assertSee('BEGIN:VCALENDAR', false);
        $response->assertSee('SUMMARY:Rapat Koordinasi Kecamatan', false);
        $response->assertSee('LOCATION:Ruang Pola Kecamatan', false);
    }

    public function test_ics_download_returns_404_for_unpublished_agenda(): void
    {
        $agenda = Agenda::create([
            'title' => 'Agenda Belum Tayang',
            'start_date' => '2026-12-22',
            'is_published' => false,
        ]);

        $this->get(route('agendas.ics', $agenda->slug))->assertNotFound();
    }

    public function test_home_page_displays_upcoming_agenda(): void
    {
        Agenda::create([
            'title' => 'Pelayanan Terpadu Kecamatan',
            'start_date' => now()->addDays(2)->toDateString(),
            'location' => 'Kantor Camat',
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Agenda Terdekat');
        $response->assertSee('Pelayanan Terpadu Kecamatan');
    }

    public function test_agenda_generates_google_calendar_and_whatsapp_urls(): void
    {
        $agenda = Agenda::create([
            'title' => 'Rakor Lintas Desa 2027',
            'start_date' => '2026-12-25',
            'location' => 'Aula Kecamatan',
            'is_annual' => true,
            'is_published' => true,
        ]);

        $this->assertStringStartsWith('https://calendar.google.com/calendar/render?', $agenda->google_calendar_url);
        $this->assertStringContainsString('Rakor', $agenda->google_calendar_url);
        $this->assertStringStartsWith('https://api.whatsapp.com/send?text=', $agenda->whatsapp_share_url);
    }
}
