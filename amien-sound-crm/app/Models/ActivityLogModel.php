<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table          = 'activity_logs';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'actor_type',
        'actor_id',
        'actor_name',
        'actor_role',
        'module',
        'action',
        'target_table',
        'target_id',
        'description',
        'changes_json',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    public function getFiltered(array $filters = [], int $limit = 150): array
    {
        $builder = $this->db->table($this->table);

        if (! empty($filters['module'])) {
            $builder->where('module', $filters['module']);
        }
        if (! empty($filters['actor_type'])) {
            $builder->where('actor_type', $filters['actor_type']);
        }
        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('actor_name', $q)
                ->orLike('action', $q)
                ->orLike('description', $q)
                ->orLike('ip_address', $q)
                ->groupEnd();
        }

        return $builder->orderBy('id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getModules(): array
    {
        $rows = $this->db->table($this->table)
            ->select('DISTINCT(module) AS module')
            ->orderBy('module', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_column($rows, 'module')));
    }

    public function buildFilterViewData(array $filters = [], int $limit = 150): array
    {
        return [
            'logs'    => $this->getFiltered($filters, $limit),
            'modules' => $this->getModules(),
            'filters' => [
                'module'     => (string) ($filters['module'] ?? ''),
                'actor_type' => (string) ($filters['actor_type'] ?? ''),
                'q'          => (string) ($filters['q'] ?? ''),
            ],
        ];
    }
}
