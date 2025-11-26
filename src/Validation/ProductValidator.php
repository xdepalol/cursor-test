<?php

namespace App\Validation;

class ProductValidator
{
    /**
     * Validate data for creating a product.
     *
     * @param array $data Parsed JSON body.
     * @return array List of validation error messages (empty if valid).
     */
    public function validateCreate(array $data): array
    {
        $errors = [];

        if (!isset($data['name']) || trim((string)$data['name']) === '') {
            $errors[] = 'The "name" field is required.';
        }

        if (isset($data['name']) && mb_strlen((string)$data['name']) > 255) {
            $errors[] = 'The "name" field must not exceed 255 characters.';
        }

        // TODO (VALIDATION EXTENSION):
        // - Add checks for forbidden characters, reserved words, etc.
        // - Add different rules for update operations.

        return $errors;
    }
}


