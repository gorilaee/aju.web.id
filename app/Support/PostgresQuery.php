<?php

namespace App\Support;

class PostgresQuery
{
    protected static function runPsql($sql)
    {
        $cmd = sprintf(
            'psql -h 127.0.0.1 -p 5432 -U postgres -d revamp_aju -t -A -c %s 2>&1',
            escapeshellarg($sql)
        );
        $output = shell_exec($cmd);
        $trimmed = trim($output);
        if ($trimmed === '' || str_starts_with($trimmed, 'ERROR') || str_starts_with($trimmed, 'psql:')) {
            return null;
        }
        return json_decode($trimmed, true);
    }

    public static function select($table, $where = [], $orderBy = null, $direction = 'asc')
    {
        $sql = "SELECT json_agg(t) FROM (SELECT * FROM {$table}";
        if (!empty($where)) {
            $clauses = [];
            foreach ($where as $col => $val) {
                $escapedVal = addslashes($val);
                $clauses[] = "{$col} = '{$escapedVal}'";
            }
            $sql .= " WHERE " . implode(' AND ', $clauses);
        }
        if ($orderBy) {
            $sql .= " ORDER BY \"{$orderBy}\" {$direction}";
        }
        $sql .= ") t;";

        $res = self::runPsql($sql);
        return collect($res ?? [])->map(fn($item) => (object)$item);
    }

    public static function first($table, $where = [])
    {
        $collection = self::select($table, $where);
        return $collection->first();
    }

    public static function find($table, $id)
    {
        return self::first($table, ['id' => $id]);
    }

    public static function insert($table, array $data)
    {
        $cols = array_keys($data);
        $vals = array_values($data);
        $colsStr = '"' . implode('", "', $cols) . '"';
        $valsStrs = array_map(fn($v) => $v === null ? 'NULL' : "'" . addslashes($v) . "'", $vals);
        $valsStr = implode(', ', $valsStrs);

        $sql = "INSERT INTO {$table} ({$colsStr}, created_at, updated_at) VALUES ({$valsStr}, NOW(), NOW()) RETURNING *;";
        $res = self::runPsql($sql);
        return count($res ?? []) > 0 ? (object)$res[0] : null;
    }

    public static function update($table, $id, array $data)
    {
        $sets = [];
        foreach ($data as $col => $val) {
            $escaped = $val === null ? 'NULL' : "'" . addslashes($val) . "'";
            $sets[] = "\"{$col}\" = {$escaped}";
        }
        $sets[] = "\"updated_at\" = NOW()";
        $setsStr = implode(', ', $sets);

        $sql = "UPDATE {$table} SET {$setsStr} WHERE id = {$id} RETURNING *;";
        $res = self::runPsql($sql);
        return count($res ?? []) > 0 ? (object)$res[0] : null;
    }

    public static function delete($table, $id)
    {
        $sql = "DELETE FROM {$table} WHERE id = {$id};";
        self::runPsql($sql);
        return true;
    }

    public static function count($table)
    {
        $sql = "SELECT COUNT(*) as cnt FROM {$table};";
        $res = self::runPsql($sql);
        return $res[0]['cnt'] ?? 0;
    }
}
