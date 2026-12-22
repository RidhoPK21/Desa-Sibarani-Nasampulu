<?php

namespace App\Http\Requests\Api\V1\Public;

use App\Http\Requests\Api\V1\ApiRequest;

// pelacakan status layanan warga: nomor tiket/registrasi + telepon pelapor
class LacakRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'nomor' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z]{3,4}-\d{8}-[A-Za-z0-9]{6}$/'],
            'telepon' => ['required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return ['nomor.regex' => 'Format nomor tidak dikenali.'];
    }
}
