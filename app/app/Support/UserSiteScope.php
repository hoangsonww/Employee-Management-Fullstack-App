<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;

class UserSiteScope
{
    public static function effectiveSiteId(Request $request, ?int $requestedSiteId): ?int
    {
        $user = $request->user();
        if (! $user) {
            return $requestedSiteId;
        }

        $role = strtoupper($user->role);
        if (in_array($role, ['ADMIN', 'HR', 'MANAGER'], true)) {
            return $requestedSiteId;
        }

        if ($role === 'SUPERVISOR') {
            $siteId = $user->employee?->home_site_id;
            if (! $siteId) {
                abort(403, 'Supervisor is not linked to a site.');
            }

            return $siteId;
        }

        if ($role === 'WORKER') {
            return $user->employee_id ? $user->employee?->home_site_id : $requestedSiteId;
        }

        return $requestedSiteId;
    }

    public static function canManageMasterData(User $user): bool
    {
        return $user->isAdminOrHr();
    }
}