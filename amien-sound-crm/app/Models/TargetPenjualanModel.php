<?php

namespace App\Models;

use CodeIgniter\Model;

class TargetPenjualanModel extends Model
{
    protected $table         = 'target_penjualan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['tahun', 'bulan', 'target_nominal', 'updated_by', 'updated_at'];

    public function getAllOrdered(): array
    {
        return $this->orderBy('tahun', 'DESC')->orderBy('bulan', 'DESC')->findAll();
    }

    /**
     * @return array<string, int>
     */
    public function getTargetMap(): array
    {
        $map = [];
        foreach ($this->findAll() as $row) {
            $key       = sprintf('%04d-%02d', (int) $row['tahun'], (int) $row['bulan']);
            $map[$key] = (int) $row['target_nominal'];
        }
        return $map;
    }

    public function upsertTarget(int $tahun, int $bulan, int $nominal, ?int $updatedBy = null): void
    {
        $existing = $this->where(['tahun' => $tahun, 'bulan' => $bulan])->first();
        $payload  = [
            'tahun'          => $tahun,
            'bulan'          => $bulan,
            'target_nominal' => max(0, $nominal),
            'updated_by'     => $updatedBy,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $this->update((int) $existing['id'], $payload);
        } else {
            $this->insert($payload);
        }
    }
}
