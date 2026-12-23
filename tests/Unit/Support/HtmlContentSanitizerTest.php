<?php

use App\Support\HtmlContentSanitizer;

it('strips script tags from paragraph html', function () {
    $clean = HtmlContentSanitizer::sanitize('<p>Bonjour</p><script>alert(1)</script>');

    expect($clean)->toContain('Bonjour')
        ->and($clean)->not->toContain('<script>')
        ->and($clean)->not->toContain('alert(1)');
});
