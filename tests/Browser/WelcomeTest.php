<?php

it('renders the welcome page', function (): void {
    $page = visit('/');

    $page->assertSee('Willkommen')
        ->assertSee('Anmelden')
        ->assertNoJavaScriptErrors();
});
