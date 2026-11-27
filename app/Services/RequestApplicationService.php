<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class RequestApplicationService
{
    public function collect(Request $request, Property $property, array $previous, array &$newPaths): array
    {
        $rules = [
            'selected_owners' => 'required|array|min:1|max:100',
            'selected_owners.*' => ['required', 'integer', 'distinct', Rule::exists('current_owners', 'id')->where('property_id', $property->id)],
            'shared_owner' => 'nullable|boolean',
            'shared_buyer' => 'nullable|boolean',
            'buyers' => 'required|array|min:1|max:20',
            'buyers.*' => 'array:name,father_name,cnic,phone,sold_price,mode,representative,cnic_front,cnic_back',
            'buyers.*.name' => 'required|string|max:255',
            'buyers.*.father_name' => 'nullable|string|max:255',
            'buyers.*.cnic' => 'nullable|digits_between:1,13',
            'buyers.*.phone' => 'required|digits:11',
            'buyers.*.sold_price' => 'nullable|numeric|min:0',
            'buyers.*.mode' => 'required|in:self,representative',
        ];
        $fileFields = [];
        foreach (array_keys((array) $request->input('buyers', [])) as $index) {
            foreach (['cnic_front', 'cnic_back'] as $field) {
                $fileFields[] = "buyers.{$index}.{$field}";
            }
            if (!$request->boolean('shared_buyer') && $request->input("buyers.{$index}.mode") === 'representative') {
                $this->representativeRules($rules, $fileFields, "buyers.{$index}.representative");
            }
        }
        foreach ((array) $request->input('selected_owners', []) as $id) {
            if (!ctype_digit((string) $id)) {
                continue;
            }
            $rules["owner_modes.{$id}"] = 'required|in:self,attorney,guardian,court_decree';
            if (!$request->boolean('shared_owner') && $request->input("owner_modes.{$id}") !== 'self') {
                $this->representativeRules($rules, $fileFields, "owner_representatives.{$id}");
            }
            foreach (['cnic_front', 'cnic_back'] as $field) {
                $fileFields[] = "owner_documents.{$id}.{$field}";
            }
        }
        if ($request->boolean('shared_owner')) {
            $this->representativeRules($rules, $fileFields, 'shared_owner_representative');
        }
        if ($request->boolean('shared_buyer')) {
            $this->representativeRules($rules, $fileFields, 'shared_buyer_representative');
        }
        foreach ($fileFields as $field) {
            $rules[$field] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240';
        }
        $validated = $request->validate($rules);
        $buyers = $validated['buyers'];
        $result = [
            'selected_owners' => array_map('intval', $validated['selected_owners']),
            'owner_modes' => $validated['owner_modes'] ?? [],
            'owner_representatives' => $validated['owner_representatives'] ?? [],
            'shared_owner' => $request->boolean('shared_owner'),
            'shared_buyer' => $request->boolean('shared_buyer'),
            'shared_owner_representative' => $validated['shared_owner_representative'] ?? null,
            'shared_buyer_representative' => $validated['shared_buyer_representative'] ?? null,
            'buyers' => $buyers,
            'files' => [],
        ];
        // Files have their own private manifest rather than being serialized as UploadedFile objects.
        foreach (Arr::dot($result) as $key => $value) {
            if ($value instanceof UploadedFile) {
                Arr::forget($result, $key);
            }
        }
        foreach ($fileFields as $field) {
            $file = $request->file($field);
            if ($file) {
                $path = $file->store('one-window/request-documents', 'local');
                if (!$path) {
                    throw new \RuntimeException('The document could not be stored. Please try again.');
                }
                $newPaths[] = $path;
                $result['files'][$field] = [
                    'id' => bin2hex(random_bytes(16)),
                    'path' => $path,
                    'name' => $file->getClientOriginalName(),
                ];
            } elseif (isset($previous['files'][$field])) {
                $result['files'][$field] = $previous['files'][$field];
            }
        }

        return $result;
    }

    private function representativeRules(array &$rules, array &$fileFields, string $prefix): void
    {
        $rules[$prefix] = 'required|array:name,father_name,cnic,phone,address,authority_document,cnic_front,cnic_back';
        $rules[$prefix . '.name'] = 'required|string|max:255';
        $rules[$prefix . '.father_name'] = 'nullable|string|max:255';
        $rules[$prefix . '.cnic'] = 'required|digits_between:1,13';
        $rules[$prefix . '.phone'] = 'required|digits:11';
        $rules[$prefix . '.address'] = 'nullable|string|max:1000';
        foreach (['authority_document', 'cnic_front', 'cnic_back'] as $field) {
            $fileFields[] = $prefix . '.' . $field;
        }
    }
}
