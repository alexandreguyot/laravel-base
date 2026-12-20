<?php

namespace Tests\Feature\Admin;

use Tests\AdminTestCase;

/**
 * Les <x-ui.*> viennent du paquet alexandreguyot/socle, plus de resources/views/components/ui.
 * Une page qui s'en sert doit toujours se rendre, avec les classes DaisyUI attendues.
 */
class ComposantsSocleTest extends AdminTestCase
{
    public function test_le_tableau_de_bord_se_rend_avec_les_cartes_du_socle(): void
    {
        $this->actingAs($this->adminUser())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('card bg-base-100', false);
    }
}
