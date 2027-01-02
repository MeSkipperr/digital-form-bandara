<?php

namespace App\Http\Requests;

use App\Models\Pengguna;
use Illuminate\Validation\Rule;

class UpdatePenggunaRequest extends StorePenggunaRequest
{
    /**
     * The username may change, but must not be used by another pengguna; an empty `kata_sandi` keeps the current
     * password. An admin cannot demote or deactivate their own account, so at least one active admin always remains.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'string', 'alpha_dash:ascii', 'max:20', Rule::unique('pengguna', 'id')->ignore($this->route('pengguna')->id, 'id')],
            'nama' => ['required', 'string', 'max:100'],
            'peran' => ['required', Rule::in($this->isAkunSendiri() ? ['admin'] : array_keys(Pengguna::DAFTAR_PERAN))],
            'kata_sandi' => ['nullable', 'string', 'min:8'],
            'aktif' => $this->isAkunSendiri() ? ['sometimes', 'boolean', 'accepted'] : ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        if (! $this->isAkunSendiri()) {
            return parent::messages();
        }

        return [
            ...parent::messages(),
            'peran.in' => 'Anda tidak bisa mengubah peran akun sendiri.',
            'aktif.accepted' => 'Anda tidak bisa menonaktifkan akun sendiri.',
        ];
    }

    protected function isAkunSendiri(): bool
    {
        return $this->route('pengguna')->is($this->user());
    }
}
