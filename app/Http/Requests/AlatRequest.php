<?php

namespace App\Http\Requests;

use App\Models\Alat;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form tambah dan ubah Alat (Admin).
 * Akses Admin sudah dijaga middleware role:admin pada route.
 */
class AlatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Kode alat disimpan dalam huruf kapital agar "prj-001" dan "PRJ-001" dianggap sama. */
    protected function prepareForValidation(): void
    {
        if (is_string($this->kode)) {
            $this->merge(['kode' => strtoupper(trim($this->kode))]);
        }
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            // Saat ubah, route('alat') berisi model yang sedang diubah sehingga kodenya sendiri diabaikan.
            'kode' => ['required', 'string', 'max:20', 'alpha_dash:ascii', Rule::unique('alat', 'kode')->ignore($this->route('alat'))],
            'kategori' => ['required', 'string', 'max:50'],
            'jumlah_total' => [
                'required', 'integer', 'min:1', 'max:1000',
                // Aturan A5 (hanya saat ubah): tidak boleh di bawah unit yang sedang dipinjam.
                function (string $attribute, mixed $value, Closure $fail): void {
                    $alat = $this->route('alat');

                    if (! $alat instanceof Alat || ! is_numeric($value)) {
                        return;
                    }

                    $dipinjam = $alat->jumlahSedangDipinjam();

                    if ((int) $value < $dipinjam) {
                        $fail("Jumlah tidak boleh kurang dari unit yang sedang dipinjam ({$dipinjam} unit).");
                    }
                },
            ],
            'kondisi' => ['required', Rule::in(array_keys(Alat::DAFTAR_KONDISI))],
            'jumlah_baik' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'jumlah_rusak_ringan' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'jumlah_rusak_berat' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'integer' => ':Attribute harus berupa bilangan bulat.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'kode.alpha_dash' => 'Kode hanya boleh berisi huruf, angka, dan tanda hubung.',
            'kode.unique' => 'Kode alat sudah digunakan.',
            'jumlah_total.min' => 'Jumlah alat minimal :min unit.',
            'jumlah_total.max' => 'Jumlah alat maksimal :max unit.',
            'kondisi.in' => 'Kondisi alat tidak valid.',
            'foto.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            'foto.image' => 'Foto harus berupa gambar JPG, PNG, atau WEBP.',
            'foto.mimes' => 'Foto harus berupa gambar JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama alat',
            'kode' => 'kode alat',
            'kategori' => 'kategori',
            'jumlah_total' => 'jumlah alat',
            'kondisi' => 'kondisi',
            'foto' => 'foto',
        ];
    }
}
