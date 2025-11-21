<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Requests;

use App\Services\Example1\Http\DataTransferObjects\BatchDto;
use Illuminate\Foundation\Http\FormRequest;

abstract class StoreBatchFormRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'checksum' => ['bail', 'required', 'string', 'size:64'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'checksum' => 'Контрольная сумма',
        ];
    }

    abstract public function getDto(): BatchDto;
}
