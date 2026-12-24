<?php

namespace App\Http\Requests;

use App\Services\Location\RegionDirectory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StoreBusinessProfileRequest extends FormRequest
{
    /**
     * Menentukan apakah request diizinkan.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi Business Profile.
     */
    protected function prepareForValidation(): void
    {
        $code = $this->input('area_code');
        if ($code === null && ! $this->user()?->businessProfile()->value('area_code')) {
            return;
        }
        $address = is_string($code) ? app(RegionDirectory::class)->address($code) : null;
        if (! $address) {
            throw ValidationException::withMessages(['area_code' => 'Pilih desa atau kelurahan yang valid.']);
        }
        $category = $this->input('category');
        $sub = $this->input('sub_category');
        $catalog = config('industries');
        if (! is_string($category) || ! is_string($sub) || ! isset($catalog[$category][$sub])) {
            throw ValidationException::withMessages(['sub_category' => 'Pilih subkategori yang sesuai dengan kategori usaha.']);
        }
        $this->merge($address);
    }

    public function rules(): array
    {
        return [

            /**
             * Informasi dasar usaha
             */
            'area_code' => ['sometimes', 'string', 'max:13'],
            'village' => [Rule::excludeIf(! $this->filled('area_code')), 'string', 'max:100'],
            'business_name' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                'string',
                'max:100',
            ],

            'sub_category' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'required', 'max:1200',
                'string',
            ],

            /**
             * Lokasi usaha
             */
            'province' => [
                'required',
                'string',
                'max:100',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'district' => [
                'nullable',
                'string',
                'max:100',
            ],

            'address' => [
                'required', 'max:500',
                'string',
            ],

            /**
             * Informasi bisnis
             */
            'business_scale' => [
                'required',
                Rule::in([
                    'micro',
                    'small',
                    'medium',
                ]),
            ],

            'target_market' => [
                'required',
                'string',
                'max:255',
            ],

            'price_range' => [
                'nullable',
                'string',
                'max:100',
            ],

            'established_year' => [
                'nullable',
                'digits:4',
                'integer',
                'min:1900',
                'max:'.date('Y'),
            ],

            'employee_count' => [
                'nullable',
                'integer',
                'min:0', 'max:1000000',
            ],

            /**
             * Media sosial
             */
            'instagram' => [
                'nullable',
                'string',
                'max:100',
            ],

            'tiktok' => [
                'nullable',
                'string',
                'max:100',
            ],

            'whatsapp' => [
                'nullable',
                'string',
                'max:20',
            ],

            'marketplace' => [
                'nullable',
                'string',
                'max:255',
            ],

            /**
             * Branding
             */
            'logo' => [
                'nullable',
                'string',
                'max:255',
            ],

            'business_photo' => [
                'nullable',
                'string',
                'max:255',
            ],

            'tagline' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    /**
     * Pesan validasi.
     */
    public function messages(): array
    {
        return [

            'business_name.required' => 'Nama usaha wajib diisi.',

            'category.required' => 'Kategori usaha wajib diisi.',

            'description.required' => 'Deskripsi usaha wajib diisi.',

            'province.required' => 'Provinsi wajib diisi.',

            'city.required' => 'Kota/Kabupaten wajib diisi.',

            'address.required' => 'Alamat usaha wajib diisi.',

            'business_scale.required' => 'Skala usaha wajib dipilih.',

            'business_scale.in' => 'Skala usaha tidak valid.',

            'target_market.required' => 'Target market wajib diisi.',

            'employee_count.integer' => 'Jumlah pegawai harus berupa angka.',

            'employee_count.min' => 'Jumlah pegawai tidak boleh kurang dari 0.',

            'established_year.digits' => 'Tahun berdiri harus terdiri dari 4 digit.',

            'established_year.max' => 'Tahun berdiri tidak boleh melebihi tahun sekarang.',
        ];
    }
}
