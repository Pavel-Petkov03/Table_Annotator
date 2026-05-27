<?php
namespace App\Services;
use App\Core\Database;

class TableExportService {
    public function rows(int $tableId): array {
        $pdo = Database::pdo();
        $cols = $pdo->prepare('SELECT * FROM table_columns WHERE table_id=? ORDER BY position');
        $cols->execute([$tableId]);
        $columns = $cols->fetchAll();
        $rows = $pdo->prepare('SELECT * FROM table_rows WHERE table_id=? ORDER BY position');
        $rows->execute([$tableId]);
        $result = [];
        foreach ($rows->fetchAll() as $row) {
            $item = ['_row_id' => $row['id']];
            foreach ($columns as $col) {
                $cell = $pdo->prepare('SELECT value FROM table_cells WHERE row_id=? AND column_id=?');
                $cell->execute([$row['id'], $col['id']]);
                $item[$col['name']] = $cell->fetchColumn() ?: '';
            }
            $result[] = $item;
        }
        return [$columns, $result];
    }
}
