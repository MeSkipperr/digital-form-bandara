<?php

namespace App\Models;

use Database\Factories\RiwayatPengecekanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

#[Table(name: 'riwayat_pengecekan')]
#[Fillable(['id_form_alat', 'id_pengguna', 'catatan', 'url_drive', 'status', 'dicek_pada'])]
class RiwayatPengecekan extends Model
{
    /** @use HasFactory<RiwayatPengecekanFactory> */
    use HasFactory;

    /**
     * Eloquent fills `dibuat_pada` on create; the table has no updated-at column.
     */
    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = null;

    /**
     * Folder of the PDF reports on the private `local` disk; they are only served through an authorized route.
     */
    public const FOLDER_PDF = 'laporan-pdf';

    /**
     * Label and badge color for each value of the `status` enum.
     *
     * @var array<string, array{label: string, warna: string}>
     */
    public const DAFTAR_STATUS = [
        'bagus' => ['label' => 'Bagus', 'warna' => '#16A34A'],
        'kurang_bagus' => ['label' => 'Kurang Bagus', 'warna' => '#D97706'],
        'tertunda' => ['label' => 'Tertunda', 'warna' => '#64748B'],
        'terlewati' => ['label' => 'Terlewati', 'warna' => '#2563EB'],
    ];

    /**
     * Human-readable inspection code shown in the detail modal, e.g. CHK-20261114-001.
     */
    public function kode(): string
    {
        return sprintf('CHK-%s-%03d', $this->dicek_pada?->format('Ymd') ?? '00000000', $this->id);
    }

    /**
     * Stored PDF report of this inspection, found by the kode at the end of its file name, or null when there is none.
     *
     * @param  list<string>|null  $daftarPdf  Files of FOLDER_PDF, passed in to list the folder once for many riwayat.
     */
    public function pathPdf(?array $daftarPdf = null): ?string
    {
        $akhiran = '_'.$this->kode().'.pdf';

        return Arr::first(
            $daftarPdf ?? Storage::disk('local')->files(self::FOLDER_PDF),
            fn (string $path): bool => str_ends_with($path, $akhiran),
        );
    }

    /**
     * The Drive link when it is a web (http/https) address, so a stored value cannot run script in the button.
     */
    public function urlDriveAman(): ?string
    {
        $skema = parse_url((string) $this->url_drive, PHP_URL_SCHEME);

        return in_array(strtolower((string) $skema), ['http', 'https'], true) ? $this->url_drive : null;
    }

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'tertunda',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dicek_pada' => 'datetime',
            'dibuat_pada' => 'datetime',
        ];
    }

    /**
     * Riwayat an officer already acted on (every status except the generated `tertunda`).
     *
     * @param  Builder<RiwayatPengecekan>  $query
     */
    #[Scope]
    protected function tercatat(Builder $query): void
    {
        $query->whereNot('status', 'tertunda');
    }

    /**
     * @return BelongsTo<FormAlat, $this>
     */
    public function formAlat(): BelongsTo
    {
        return $this->belongsTo(FormAlat::class, 'id_form_alat');
    }

    /**
     * @return BelongsTo<Pengguna, $this>
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }
}
