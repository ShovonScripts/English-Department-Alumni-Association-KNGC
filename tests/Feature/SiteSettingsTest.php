<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_site_name_and_short_name_and_see_them_persisted(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->put(route('admin.settings.update'), [
            'site_name' => 'Custom Alumni Association Name',
            'site_short_name' => 'CUSTOM-EDAA',
            'contact_email' => 'custom@edaa.local',
            'announcement_enabled' => '1',
            'announcement_text' => 'Annual Reunion Registration Open!',
        ])->assertRedirect(route('admin.settings.index'));

        $this->assertSame('Custom Alumni Association Name', SiteSetting::siteName());
        $this->assertSame('CUSTOM-EDAA', SiteSetting::siteShortName());

        // Reloading the settings page shows the saved values, not hardcoded config defaults.
        $this->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Custom Alumni Association Name')
            ->assertSee('CUSTOM-EDAA');

        // Public pages reflect updated site name, short name, and announcement bar.
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Custom Alumni Association Name')
            ->assertSee('CUSTOM-EDAA')
            ->assertSee('Annual Reunion Registration Open!');
    }
}
