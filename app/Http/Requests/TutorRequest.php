<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TutorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Apenas logados podem enviar esse formulário
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $tutor = $this->route('tutor');

        $tutorId = $tutor ? $tutor->id : null;

        return [
            'name'      => ['required', 'string', 'max:255'],
            'cpf'       => [
                'required', 
                'string', 
                'max:14', 
                Rule::unique('tutors', 'cpf')->ignore($tutorId)
                ],
            'phone'     => ['required', 'string', 'max:20'],
            'address'   => ['nullable', 'string', 'max:255'],
        ];
    }


    public function messages(): array
    {
        return [
            'name.required'     => 'O nome do Tutor é obrigatório.',
            'cpf.required'      => 'O Nomor Identitas é obrigatório.',
            'cpf.unique'        => 'Este Nomor Identitas já está cadastrado no sistema.',
            'phone.required'    => 'O telefone de contato é obrigatório.',
        ];
    }
}
