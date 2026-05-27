<?php
namespace App\Services;
use App\Core\Database;
use PDO;

class TableImportService {
    public function import(int $projectId, int $userId, string $name, string $type, string $tmpPath, string $originalName): int {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $rows = $type === 'json' ? $this->readJson($tmpPath) : $this->readCsv($tmpPath);
            if (count($rows) < 1) throw new \RuntimeException('Файлът няма данни.');
            $headers = array_keys($rows[0]);
            $stmt = $pdo->prepare('INSERT INTO data_tables(project_id,name,source_type) VALUES(?,?,?)');
            $stmt->execute([$projectId, $name, $type]);
            $tableId = (int)$pdo->lastInsertId();
            $stmt = $pdo->prepare('INSERT INTO import_batches(table_id,filename,imported_by) VALUES(?,?,?)');
            $stmt->execute([$tableId, $originalName, $userId]);
            $batchId = (int)$pdo->lastInsertId();
            $colIds = [];
            $stmt = $pdo->prepare('INSERT INTO table_columns(table_id,name,position) VALUES(?,?,?)');
            foreach ($headers as $i => $header) {
                $stmt->execute([$tableId, $header, $i + 1]);
                $colIds[$header] = (int)$pdo->lastInsertId();
            }
            $rowStmt = $pdo->prepare('INSERT INTO table_rows(table_id,batch_id,position) VALUES(?,?,?)');
            $cellStmt = $pdo->prepare('INSERT INTO table_cells(row_id,column_id,value) VALUES(?,?,?)');
            foreach ($rows as $i => $row) {
                $rowStmt->execute([$tableId, $batchId, $i + 1]);
                $rowId = (int)$pdo->lastInsertId();
                foreach ($headers as $header) {
                    $cellStmt->execute([$rowId, $colIds[$header], $row[$header] ?? null]);
                }
            }
            $pdo->commit();
            return $tableId;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    private function readCsv(string $path): array {
        $handle = fopen($path, 'r');
        if (!$handle) return [];
        $headers = fgetcsv($handle);
        if (!$headers) return [];
        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            $row = [];
            foreach ($headers as $i => $header) $row[$header] = $data[$i] ?? '';
            $rows[] = $row;
        }
        fclose($handle);
        return $rows;
    }
    private function readJson(string $path): array {
        $decoded = json_decode(file_get_contents($path), true);
        if (!is_array($decoded)) return [];
        return array_values(array_filter($decoded, 'is_array'));
    }
}
