<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Database;
use App\Core\View;
use App\Services\TableImportService;

class ProjectController {
    public function create(): void {
        Auth::requireLogin();
        $stmt = Database::pdo()->prepare('INSERT INTO projects(workspace_id,name,description) VALUES(?,?,?)');
        $stmt->execute([(int)$_POST['workspace_id'], $_POST['name'] ?? '', $_POST['description'] ?? '']);
        header('Location: /workspace?id=' . (int)$_POST['workspace_id']);
    }
    public function show(): void {
        Auth::requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $pdo = Database::pdo();
        $p = $pdo->prepare('SELECT p.*, w.name workspace_name, w.id workspace_id FROM projects p JOIN workspaces w ON w.id=p.workspace_id WHERE p.id=?'); $p->execute([$id]); $p = $p->fetch();
        $tables = $pdo->prepare('SELECT * FROM data_tables WHERE project_id=? ORDER BY created_at DESC'); $tables->execute([$id]);
        $items = '';
        foreach ($tables->fetchAll() as $t) $items .= '<li><a href="/table?id=' . $t['id'] . '">' . htmlspecialchars($t['name']) . '</a><span>' . htmlspecialchars($t['source_type']) . '</span></li>';
        $html = '<p><a href="/workspace?id=' . $p['workspace_id'] . '">← ' . htmlspecialchars($p['workspace_name']) . '</a></p><section class="grid"><form method="post" action="/tables/import" enctype="multipart/form-data" class="card"><h2>Import CSV/JSON</h2><input type="hidden" name="project_id" value="' . $id . '"><label>Име на таблица</label><input name="name" required><label>Тип</label><select name="type"><option value="csv">CSV</option><option value="json">JSON</option></select><label>Файл</label><input type="file" name="data_file" required><button>Import</button></form><div class="card"><h2>Tables</h2><ul class="list">' . $items . '</ul></div></section>';
        View::render($p ? $p['name'] : 'Project', $html);
    }
    public function import(): void {
        Auth::requireLogin();
        if (!isset($_FILES['data_file'])) throw new \RuntimeException('Няма файл.');
        $service = new TableImportService();
        $tableId = $service->import((int)$_POST['project_id'], Auth::user()['id'], $_POST['name'], $_POST['type'], $_FILES['data_file']['tmp_name'], $_FILES['data_file']['name']);
        header('Location: /table?id=' . $tableId);
    }
}
