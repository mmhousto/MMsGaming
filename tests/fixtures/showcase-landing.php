<?php
// Test page: Ricomet's content shown as a Showcase page by another developer,
// to check templates/game-landing.php's 'showcase' mode.
$landing = require __DIR__ . '/../../Ricomet/press-kit.php';
$landing['slug'] = 'Test-Showcase';
$landing['showcase'] = true;
$landing['developer'] = ['name' => 'Pixel Pine Games', 'url' => 'https://pixelpine.example/'];
require __DIR__ . '/../../templates/game-landing.php';
