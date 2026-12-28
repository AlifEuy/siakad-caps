<?php

namespace App\Models;

use App\Support\Peran;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

#[Fillable(['name', 'username', 'nip', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::updating(function (self $user): void {
            if ($user->isDirty('is_active') && ! $user->is_active) {
                $user->setRememberToken(Str::random(60));
            }
        });

        static::updated(function (self $user): void {
            if ($user->wasChanged('is_active') && ! $user->is_active && config('session.driver') === 'database') {
                DB::connection(config('session.connection'))
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)->delete();
            }
        });
    }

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
            'is_active' => 'boolean',
        ];
    }

    public function rombelDiwalikan(): HasMany
    {
        return $this->hasMany(Rombel::class, 'wali_user_id');
    }

    public function sinkronkanStatusOrtu(): void
    {
        if ($this->role !== Peran::ORANG_TUA) {
            return;
        }

        $aktif = Siswa::where('ortu_user_id', $this->id)
            ->where('status', Siswa::AKTIF)
            ->exists();

        if ($this->is_active !== $aktif) {
            $this->update(['is_active' => $aktif]);
        }
    }

    public function anak(): HasMany
    {
        return $this->hasMany(Siswa::class, 'ortu_user_id');
    }
}
