<?php

namespace Tests\Feature\Admin;

use Filament\Facades\Filament;
use Tests\AdminTestCase;

/**
 * Smoke test de rendu : les erreurs de Filament (sidebar, directives Blade,
 * icônes manquantes) n'apparaissent qu'au rendu complet des pages.
 */
class FilamentPanelRenderTest extends AdminTestCase
{
    public function test_panel_dashboard_renders(): void
    {
        $this->actingAs($this->adminUser())
            ->get('/admin')
            ->assertOk();
    }

    public function test_every_resource_index_renders(): void
    {
        $user = $this->adminUser();

        foreach (Filament::getPanel('admin')->getResources() as $resource) {
            if (! $resource::hasPage('index')) {
                continue;
            }

            $response = $this->actingAs($user)
                ->get($resource::getUrl('index', panel: 'admin'));

            $this->assertSame(200, $response->status(), "{$resource} : ".$response->exception?->getMessage());
        }
    }
}
