<?php

namespace App\Traits;

trait SanitizesInputTrait
{
    /**
     * លុប HTML Tags ចេញពី Input មុន Save ចូល Database
     * (Defense-in-depth — API JSON Response ក៏គួរ Escape នៅ Frontend ដែរ)
     */
    protected function sanitize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return strip_tags(trim($value));
    }

    protected function sanitizeArray(array $data, array $fields): array
    {
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $this->sanitize($data[$field]);
            }
        }

        return $data;
    }
}