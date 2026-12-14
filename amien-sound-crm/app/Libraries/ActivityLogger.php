<?php

namespace App\Libraries;

use App\Models\ActivityLogModel;
use Throwable;

class ActivityLogger
{
    public static function record(
        string $action,
        string $module,
        string $description,
        array|string|null $actorOrTable = null,
        array|int|null $metaOrTargetId = null,
        array $changes = [],
        ?int $actorId = null,
        ?string $actorName = null,
        ?string $actorRole = null,
        ?string $actorType = null
    ): void {
        try {
            $db = db_connect();
            if (! $db->tableExists('activity_logs')) {
                return;
            }

            $targetTable = null;
            $targetId    = null;
            $finalChange = $changes;

            if (is_array($actorOrTable)) {
                $actorType = isset($actorOrTable['actor_type']) ? (string) $actorOrTable['actor_type'] : $actorType;
                $actorId   = isset($actorOrTable['actor_id']) ? (int) $actorOrTable['actor_id'] : $actorId;
                $actorName = isset($actorOrTable['actor_name']) ? (string) $actorOrTable['actor_name'] : $actorName;
                $actorRole = isset($actorOrTable['actor_role']) ? (string) $actorOrTable['actor_role'] : $actorRole;
            } elseif (is_string($actorOrTable) && $actorOrTable !== '') {
                $targetTable = $actorOrTable;
            }

            if (is_array($metaOrTargetId)) {
                $targetTable = isset($metaOrTargetId['subject_type']) ? (string) $metaOrTargetId['subject_type'] : $targetTable;
                $targetId    = isset($metaOrTargetId['subject_id']) ? (int) $metaOrTargetId['subject_id'] : $targetId;
                $extraChange = array_diff_key($metaOrTargetId, ['subject_type' => true, 'subject_id' => true]);
                if (! empty($extraChange)) {
                    $finalChange = array_merge($finalChange, $extraChange);
                }
            } elseif (is_int($metaOrTargetId)) {
                $targetId = $metaOrTargetId;
            }

            $request   = service('request');
            $ipAddress = method_exists($request, 'getIPAddress') ? (string) $request->getIPAddress() : '127.0.0.1';
            $userAgent = '';
            if (method_exists($request, 'getUserAgent')) {
                $userAgent = mb_substr((string) $request->getUserAgent(), 0, 255);
            }

            if ($actorName === null || $actorRole === null || $actorType === null) {
                if (session()->get('isLoggedIn')) {
                    $actorType ??= 'staff';
                    $actorId   ??= (int) session()->get('id');
                    $actorName ??= (string) (session()->get('nama') ?: 'Staff');
                    $actorRole ??= (string) (session()->get('role') ?: 'admin');
                } elseif (session()->get('member_id')) {
                    $actorType ??= 'member';
                    $actorId   ??= (int) session()->get('member_id');
                    $actorName ??= (string) (session()->get('member_nama') ?: 'Member');
                    $actorRole ??= 'member';
                } else {
                    $actorType ??= 'guest';
                    $actorName ??= 'Tamu / Sistem';
                    $actorRole ??= 'guest';
                }
            }

            (new ActivityLogModel())->insert([
                'actor_type'   => mb_substr($actorType, 0, 20),
                'actor_id'     => $actorId,
                'actor_name'   => mb_substr($actorName, 0, 120),
                'actor_role'   => mb_substr($actorRole, 0, 20),
                'module'       => mb_substr($module, 0, 50),
                'action'       => mb_substr($action, 0, 50),
                'target_table' => $targetTable ? mb_substr($targetTable, 0, 60) : null,
                'target_id'    => $targetId,
                'description'  => mb_substr($description, 0, 255),
                'changes_json' => ! empty($finalChange) ? json_encode($finalChange, JSON_UNESCAPED_UNICODE) : null,
                'ip_address'   => mb_substr($ipAddress ?: '127.0.0.1', 0, 45),
                'user_agent'   => $userAgent ?: null,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $e) {
            // Jangan gagalkan alur utama.
        }
    }
}
