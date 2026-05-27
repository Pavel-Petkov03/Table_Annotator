<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Database;
use App\Core\View;

class WorkspaceController {
    public function index(): void {
        Auth::requireLogin();
        $pdo = Database::pdo();
        $stmt = $pdo->query('SELECT w.*, u.name user_name FROM workspaces w JOIN users u ON u.id=w.user_id ORDER BY w.created_at DESC');
        $items = '';
        foreach ($stmt->fetchAll() as $w) {
            $items .= '<li><a href="/workspace?id=' . $w['id'] . '">' . htmlspecialchars($w['name']) . '</a><span>' . htmlspecialchars($w['description'] ?? '') . '</span></li>';
        }
        $html = '<section class="grid"><form method="post" action="/workspaces" class="card"><h2>Нов workspace</h2><label>Име</label><input name="name" required><label>Описание</label><textarea name="description"></textarea><button>Създай</button></form><div class="card"><h2>Workspaces</h2><ul class="list">' . $items . '</ul></div></section>';
        View::render('Workspaces', $html);
    }
    public function create(): void {
        Auth::requireLogin();
        $stmt = Database::pdo()->prepare('INSERT INTO workspaces(user_id,name,description) VALUES(?,?,?)');
        $stmt->execute([Auth::user()['id'], $_POST['name'] ?? '', $_POST['description'] ?? '']);
        header('Location: /');
    }
    public function show(): void {
        Auth::requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $pdo = Database::pdo();
        $w = $pdo->prepare('SELECT * FROM workspaces WHERE id=?'); $w->execute([$id]); $w = $w->fetch();
        $projects = $pdo->prepare('SELECT * FROM projects WHERE workspace_id=? ORDER BY created_at DESC'); $projects->execute([$id]);
        $items = '';
        foreach ($projects->fetchAll() as $p) $items .= '<li><a href="/project?id=' . $p['id'] . '">' . htmlspecialchars($p['name']) . '</a><span>' . htmlspecialchars($p['description'] ?? '') . '</span></li>';
        $html = '<p><a href="/">← Workspaces</a></p><section class="grid"><form method="post" action="/projects" class="card"><h2>Нов проект</h2><input type="hidden" name="workspace_id" value="' . $id . '"><label>Име</label><input name="name" required><label>Описание</label><textarea name="description"></textarea><button>Създай</button></form><div class="card"><h2>Projects</h2><ul class="list">' . $items . '</ul></div></section>';
        View::render($w ? $w['name'] : 'Workspace', $html);
    }
}
