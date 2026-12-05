<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;

class HomePageTest extends DuskTestCase
{
    /**
     * A Dusk test example.
     */
    public function testHomePageTitle(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                    ->assertTitle('Welcome to Golmarket');
        });
    }
}
