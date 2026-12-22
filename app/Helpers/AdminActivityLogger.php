<?php

namespace App\Helpers;

use App\Models\Admin;
use App\Models\AdminActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminActivityLogger
{
    public static function log(string $action, string $description, $target = null, array $context = [], ?Admin $admin = null): void
    {
        try {
            [$targetType, $targetId] = self::normalizeTarget($target);
            $request = app()->bound('request') ? request() : null;
            $resolvedAdmin = $admin ?: Auth::guard('admin')->user();

            AdminActivityLog::create([
                'admin_id' => $resolvedAdmin?->id,
                'action' => $action,
                'description' => $description,
                'target_type' => $targetType,
                'target_id' => $targetId,
                'route_name' => $request?->route()?->getName(),
                'ip_address' => $request?->ip(),
                'user_agent' => $request?->userAgent(),
                'context' => empty($context) ? null : $context,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Admin activity logging failed.', [
                'action' => $action,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private static function normalizeTarget($target): array
    {
        if ($target instanceof Model) {
            return [get_class($target), (string) $target->getKey()];
        }

        if (is_array($target)) {
            return [
                $target['type'] ?? null,
                isset($target['id']) ? (string) $target['id'] : null,
            ];
        }

        if (is_scalar($target)) {
            return [null, (string) $target];
        }

        return [null, null];
    }
}
