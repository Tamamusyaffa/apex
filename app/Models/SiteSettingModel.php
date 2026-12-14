<?php

namespace App\Models;

use CodeIgniter\Model;

class SiteSettingModel extends Model
{
    protected $table            = 'site_settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'setting_key',
        'setting_value',
        'setting_group',
        'updated_at',
    ];

    protected $useTimestamps = false;

    /**
     * @return array<string, string>
     */
    public function getAll(): array
    {
        $settings = [];

        foreach ($this->findAll() as $row) {
            $settings[$row['setting_key']] = (string) $row['setting_value'];
        }

        return $settings;
    }

    /**
     * @param array<string, string|null> $values
     * @param array<string, string>      $groups Setting key => group name.
     */
    public function saveSettings(array $values, array $groups = []): void
    {
        $now = date('Y-m-d H:i:s');

        foreach ($values as $key => $value) {
            $existing = $this->where('setting_key', $key)->first();
            $group    = $groups[$key] ?? ($existing['setting_group'] ?? 'general');

            if ($existing) {
                $this->update((int) $existing['id'], [
                    'setting_value' => (string) $value,
                    'setting_group' => $group,
                    'updated_at'    => $now,
                ]);
            } else {
                $this->insert([
                    'setting_key'   => $key,
                    'setting_value' => (string) $value,
                    'setting_group' => $group,
                    'updated_at'    => $now,
                ]);
            }
        }
    }
}
