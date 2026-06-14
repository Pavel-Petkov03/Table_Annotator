<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Database;
use App\Core\View;
use App\Services\TableExportService;

class TableController {
    public function show(): void {
        Auth::requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $search = trim($_GET['search'] ?? '');
        $pdo = Database::pdo();
        $tableStmt = $pdo->prepare('SELECT t.*, p.id project_id, p.name project_name FROM data_tables t JOIN projects p ON p.id=t.project_id WHERE t.id=?');
        $tableStmt->execute([$id]); $table = $tableStmt->fetch();
        [$columns, $rows] = (new TableExportService())->rows($id);
        if ($search !== '') $rows = array_values(array_filter($rows, fn($r) => str_contains(mb_strtolower(json_encode($r, JSON_UNESCAPED_UNICODE)), mb_strtolower($search))));
        $thead = '<th>#</th>';
        foreach ($columns as $c) $thead .= '<th>' . htmlspecialchars($c['name']) . '</th>';
        $thead .= '<th>Annotation</th>';
        $tbody = '';
        foreach (array_slice($rows, 0, 100) as $r) {
            $tbody .= '<tr><td>' . $r['_row_id'] . '</td>';
            foreach ($columns as $c) $tbody .= '<td data-row="' . $r['_row_id'] . '" data-col="' . $c['id'] . '">' . htmlspecialchars($r[$c['name']] ?? '') . '</td>';
            $tbody .= '<td><form method="post" action="/annotations" class="inline">'
                    . '<input type="hidden" name="table_id" value="' . $id . '">'
                    . '<input type="hidden" name="row_id" value="' . $r['_row_id'] . '">'
                    . '<input type="hidden" name="column_id" value="">'
                    . '<input name="note" placeholder="Бележка за ред">'
                    . '<button>+</button></form></td></tr>';
        }
        $ann = $pdo->prepare('SELECT a.*, u.name user_name FROM annotations a JOIN users u ON u.id=a.user_id WHERE table_id=? ORDER BY created_at DESC'); $ann->execute([$id]);
        $annHtml = '';
        foreach ($ann->fetchAll() as $a) $annHtml .= '<li><strong>' . htmlspecialchars($a['status']) . '</strong> row #' . htmlspecialchars($a['row_id'] ?? '-') . ': ' . htmlspecialchars($a['note']) . ' <a href="/annotations/status?id=' . $a['id'] . '&status=accepted&table_id=' . $id . '">accept</a> <a href="/annotations/status?id=' . $a['id'] . '&status=rejected&table_id=' . $id . '">reject</a></li>';
        $html = '<p><a href="/project?id=' . $table['project_id'] . '">← ' . htmlspecialchars($table['project_name']) . '</a></p><div class="actions"><form><input type="hidden" name="id" value="' . $id . '"><input name="search" value="' . htmlspecialchars($search) . '" placeholder="Search/filter"><button>Filter</button></form><a class="button" href="/export?id=' . $id . '&type=csv">Export CSV</a><a class="button" href="/export?id=' . $id . '&type=json">Export JSON</a><a class="danger" href="/rollback?id=' . $id . '" onclick="return confirm(\'Delete last import batch?\')">Rollback last batch</a></div><div class="table-wrap"><table><thead><tr>' . $thead . '</tr></thead><tbody>' . $tbody . '</tbody></table></div><section class="card"><h2>Annotations</h2><ul class="list">' . $annHtml . '</ul></section>';
        View::render($table ? $table['name'] : 'Table', $html);
    }
    public function annotate(): void {
        Auth::requireLogin();
        $stmt = Database::pdo()->prepare('INSERT INTO annotations(table_id,row_id,column_id,user_id,note,status) VALUES(?,?,?,?,?,?)');
        $stmt->execute([(int)$_POST['table_id'], $_POST['row_id'] ?: null, $_POST['column_id'] ?: null, Auth::user()['id'], $_POST['note'], 'draft']);
        header('Location: /table?id=' . (int)$_POST['table_id']);
    }
    public function status(): void {
        Auth::requireLogin();
        $stmt = Database::pdo()->prepare('UPDATE annotations SET status=? WHERE id=?');
        $stmt->execute([$_GET['status'], (int)$_GET['id']]);
        header('Location: /table?id=' . (int)$_GET['table_id']);
    }
    public function export(): void {
        Auth::requireLogin();
        $id = (int)$_GET['id']; $type = $_GET['type'] ?? 'json';
        [$columns, $rows] = (new TableExportService())->rows($id);
        foreach ($rows as &$row) unset($row['_row_id']);
        if ($type === 'csv') {
            header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="table_' . $id . '.csv"');
            $out = fopen('php://output', 'w'); if ($rows) fputcsv($out, array_keys($rows[0])); foreach ($rows as $row) fputcsv($out, $row); fclose($out); exit;
        }
        header('Content-Type: application/json; charset=utf-8'); header('Content-Disposition: attachment; filename="table_' . $id . '.json"');
        echo json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); exit;
    }
    public function rollback(): void {
        Auth::requireLogin();
        $id = (int)$_GET['id'];
        $pdo = Database::pdo();
        $batch = $pdo->prepare('SELECT id FROM import_batches WHERE table_id=? ORDER BY created_at DESC LIMIT 1'); $batch->execute([$id]);
        if ($batchId = $batch->fetchColumn()) { $del = $pdo->prepare('DELETE FROM import_batches WHERE id=?'); $del->execute([$batchId]); }
        header('Location: /table?id=' . $id);
    }
}
