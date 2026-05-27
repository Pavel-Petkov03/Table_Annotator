<?php
namespace App\Core;

class View {
    public static function render(string $title, string $content): void {
        $user = Auth::user();
        echo '<!doctype html><html lang="bg"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . htmlspecialchars($title) . '</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>';
        echo '<header><div class="brand">Table Annotator</div><nav>';
        if ($user) echo '<a href="/">Workspaces</a><a href="/logout">Logout (' . htmlspecialchars($user['name']) . ')</a>';
        echo '</nav></header><main><h1>' . htmlspecialchars($title) . '</h1>' . $content . '</main><script src="/assets/js/app.js"></script></body></html>';
    }
}
