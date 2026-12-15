<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Thao tac bang khoa chinh ghep: role_permissions (id_role, id_permission).
 */
class PhanQuyenVaiTroRepository
{
    public function layQuyenTheoVaiTro(int $idRole): Collection
    {
        return DB::table('role_permissions as rp')
            ->join('permissions as p', 'p.id_permission', '=', 'rp.id_permission')
            ->where('rp.id_role', $idRole)
            ->select('p.id_permission', 'p.code', 'p.name')
            ->get();
    }
}
