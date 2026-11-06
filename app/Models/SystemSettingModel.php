<?php

namespace App\Models;

use CodeIgniter\Model;

class SystemSettingModel extends Model
{
    protected $table            = 'system_settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['key_name', 'val', 'label', 'description'];

    public function getMap(): array
    {
        $rows = $this->findAll();
        $map = [];
        foreach ($rows as $r) {
            $map[$r['key_name']] = $r['val'];
        }
        return $map;
    }

    public function getVal(string $key, ?string $default = null): ?string
    {
        $row = $this->where('key_name', $key)->first();
        return $row !== null ? (string) $row['val'] : $default;
    }

    public function setVal(string $key, string $val): void
    {
        $existing = $this->where('key_name', $key)->first();
        if ($existing) {
            $this->update($existing['id'], ['val' => $val]);
        } else {
            $this->insert(['key_name' => $key, 'val' => $val]);
        }
    }
}

