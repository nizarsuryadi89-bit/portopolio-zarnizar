<?php

use Illuminate\Support\Facades\Storage;

test('public storage fallback serves uploaded blog and portfolio images when symlink is absent', function (): void {
    Storage::fake('public');
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aDVUAAAAASUVORK5CYII=');
    Storage::disk('public')->put('posts/sample-blog.png', $png);

    $this->get('/storage/posts/sample-blog.png')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});

test('public storage fallback blocks path traversal, dotfiles, and non-allowlisted file types', function (string $path): void {
    Storage::fake('public');
    Storage::disk('public')->put('posts/shell.php', '<?php echo "bad";');
    Storage::disk('public')->put('posts/.hidden.png', 'secret');
    Storage::disk('public')->put('posts/vector.svg', '<svg onload="alert(1)"></svg>');

    $this->get('/storage/'.$path)->assertNotFound();
})->with([
    'missing file' => ['posts/does-not-exist.jpg'],
    'path traversal' => ['posts/../../.env'],
    'dotfile' => ['posts/.hidden.png'],
    'php script' => ['posts/shell.php'],
    'svg active content' => ['posts/vector.svg'],
]);
