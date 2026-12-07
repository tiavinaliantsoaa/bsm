<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class JobOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['open' => $this->boolean('open')]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'pole' => ['required', 'string', 'max:120'],
            'contract' => ['required', 'string', 'max:40'],
            'schedule' => ['required', 'string', 'max:60'],
            'location' => ['required', 'string', 'max:120'],
            'lead' => ['required', 'string', 'max:500'],
            'missions' => ['required', 'string', 'max:4000'],
            'profile' => ['required', 'string', 'max:4000'],
            'open' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'intitulé',
            'pole' => 'pôle',
            'contract' => 'contrat',
            'schedule' => 'temps de travail',
            'location' => 'lieu',
            'lead' => 'accroche',
            'missions' => 'missions',
            'profile' => 'profil recherché',
        ];
    }
}
