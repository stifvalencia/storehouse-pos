<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use App\Models\Permission;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $type
 * @property string $role
 * @property string|null $photo
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'photo',
        'company_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is usuario.
     */
    public function isUsuario(): bool
    {
        return in_array($this->role, ['usuario', 'cajero', 'estudiante']);
    }

    /**
     * Check if user is empresa.
     */
    public function isEmpresa(): bool
    {
        return $this->role === 'empresa';
    }

    /**
     * Check if user is cajero.
     */
    public function isCajero(): bool
    {
        return $this->role === 'cajero';
    }

    /**
     * Company that owns this user account.
     */
    public function company()
    {
        return $this->belongsTo(companies::class, 'company_id');
    }

    /**
     * Verifica si el usuario tiene acceso a una empresa determinada.
     */
    public function esDeEmpresa(companies $company): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->company_id !== null && (int) $this->company_id === (int) $company->id;
    }

    /**
     * Check if user has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $permissions = $this->getPermissions();

        return in_array($permission, $permissions);
    }

    /**
     * Check if user has any of the given permissions.
     */
    public function hasAnyPermission(array $permissions): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $userPermissions = $this->getPermissions();

        return !empty(array_intersect($permissions, $userPermissions));
    }

    /**
     * Check if user has all of the given permissions.
     */
    public function hasAllPermissions(array $permissions): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $userPermissions = $this->getPermissions();

        return empty(array_diff($permissions, $userPermissions));
    }

    /**
     * Get all permissions for the user.
     */
    public function getPermissions(): array
    {
        if ($this->isAdmin()) {
            return \App\Models\Permission::pluck('name')->toArray();
        }

        return Cache::remember("user_permissions:{$this->id}", 3600, function () {
            return $this->permissions()->pluck('name')->toArray();
        });
    }

    /**
     * Permissions belonging to the user.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permissions', 'user_id', 'permission_id')
            ->withTimestamps();
    }

    /**
     * Get a display-friendly role name.
     */
    public function getRoleDisplayAttribute(): string
    {
        return match($this->role) {
            'admin' => 'Administrador',
            'cajero' => 'Cajero',
            'empresa' => 'Empresa',
            'usuario' => 'Usuario',
            'estudiante' => 'Estudiante',
            default => ucfirst($this->role),
        };
    }

    /**
     * Get role badge color class.
     */
    public function getRoleBadgeAttribute(): string
    {
        return match($this->role) {
            'admin' => 'danger',
            'cajero' => 'warning text-dark',
            'empresa' => 'success',
            'usuario' => 'primary',
            'estudiante' => 'info text-dark',
            default => 'secondary',
        };
    }
}
