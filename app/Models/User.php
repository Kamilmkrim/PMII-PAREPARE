<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
        'peran',
        'pilihan_id',
        'aktif',
    ];

    /** Super admin mengelola semuanya; akun komisariat dan rayon hanya melihat kader wilayahnya dan galeri miliknya. */
    public const PERAN = ['super' => 'Super admin', 'komisariat' => 'Komisariat', 'rayon' => 'Rayon'];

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
            'aktif' => 'boolean',
        ];
    }

    /** Pilihan komisariat atau rayon yang dipegang akun wilayah. */
    public function pilihan()
    {
        return $this->belongsTo(Pilihan::class);
    }

    public function isSuper(): bool
    {
        return $this->peran === 'super';
    }

    /** Nama komisariat/rayon akun ini, misalnya "Rayon FUAD IAIN Parepare"; null untuk super admin. */
    public function wilayah(): ?string
    {
        return $this->isSuper() ? null : $this->pilihan?->nama;
    }

    /** Nama komisariat akun: komisariatnya sendiri, atau komisariat induk rayonnya. */
    public function komisariat(): ?string
    {
        return match ($this->peran) {
            'komisariat' => $this->pilihan?->nama,
            'rayon' => $this->pilihan?->induk?->nama,
            default => null,
        };
    }

    /** Nama untuk jejak validasi: "Nama (Rayon X)", tanpa mengulang nama wilayah yang sudah ada di nama akun. */
    public function namaJejak(): string
    {
        $label = $this->labelPeran();

        return str_contains($this->name, $label) ? $this->name : $this->name . ' (' . $label . ')';
    }

    /** Label singkat untuk tampilan: "Super admin" atau "Rayon FUAD IAIN Parepare". */
    public function labelPeran(): string
    {
        return $this->wilayah() ?? self::PERAN[$this->peran] ?? $this->peran;
    }
}
