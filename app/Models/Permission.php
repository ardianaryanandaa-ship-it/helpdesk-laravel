<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['slug', 'name', 'menu'])]
class Permission extends Model
{
    public const DASHBOARD_VIEW = 'dashboard.view';

    public const PROFILE_MANAGE = 'profile.manage';

    public const CATEGORIES_MANAGE = 'categories.manage';

    public const USERS_MANAGE = 'users.manage';

    public const REPORTS_VIEW = 'reports.view';

    public const PERMISSIONS_MANAGE = 'permissions.manage';

    public const TICKETS_VIEW_ANY = 'tickets.view-any';

    public const TICKETS_VIEW_ASSIGNED = 'tickets.view-assigned';

    public const TICKETS_VIEW_OWN = 'tickets.view-own';

    public const TICKETS_CREATE = 'tickets.create';

    public const TICKETS_UPDATE_ANY = 'tickets.update-any';

    public const TICKETS_UPDATE_ASSIGNED = 'tickets.update-assigned';

    public const TICKETS_DELETE_ANY = 'tickets.delete-any';

    public const TICKETS_ASSIGN = 'tickets.assign';

    public const TICKETS_COMMENT = 'tickets.comment';

    public const TICKETS_COMMENT_INTERNAL = 'tickets.comment-internal';

    public const TICKETS_ATTACH = 'tickets.attach';

    public const DEFINITIONS = [
        self::DASHBOARD_VIEW => ['name' => 'Akses dashboard', 'menu' => 'Dashboard'],
        self::PROFILE_MANAGE => ['name' => 'Akses dan ubah profil sendiri', 'menu' => 'Profil'],
        self::TICKETS_VIEW_ANY => ['name' => 'Lihat semua tiket', 'menu' => 'Tiket'],
        self::TICKETS_VIEW_ASSIGNED => ['name' => 'Lihat tiket yang ditugaskan', 'menu' => 'Tiket'],
        self::TICKETS_VIEW_OWN => ['name' => 'Lihat tiket sendiri', 'menu' => 'Tiket'],
        self::TICKETS_CREATE => ['name' => 'Buat tiket', 'menu' => 'Tiket'],
        self::TICKETS_UPDATE_ANY => ['name' => 'Ubah semua tiket', 'menu' => 'Tiket'],
        self::TICKETS_UPDATE_ASSIGNED => ['name' => 'Ubah tiket yang ditugaskan', 'menu' => 'Tiket'],
        self::TICKETS_DELETE_ANY => ['name' => 'Hapus tiket', 'menu' => 'Tiket'],
        self::TICKETS_ASSIGN => ['name' => 'Tugaskan teknisi', 'menu' => 'Tiket'],
        self::TICKETS_COMMENT => ['name' => 'Beri komentar', 'menu' => 'Tiket'],
        self::TICKETS_COMMENT_INTERNAL => ['name' => 'Buat dan lihat catatan internal', 'menu' => 'Tiket'],
        self::TICKETS_ATTACH => ['name' => 'Unggah lampiran tiket', 'menu' => 'Tiket'],
        self::CATEGORIES_MANAGE => ['name' => 'Kelola kategori masalah', 'menu' => 'Master Data'],
        self::USERS_MANAGE => ['name' => 'Kelola pengguna dan teknisi', 'menu' => 'Master Data'],
        self::REPORTS_VIEW => ['name' => 'Lihat laporan', 'menu' => 'Laporan'],
        self::PERMISSIONS_MANAGE => ['name' => 'Kelola hak akses role', 'menu' => 'Hak Akses'],
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }
}
