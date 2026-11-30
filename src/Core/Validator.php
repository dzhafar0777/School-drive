<?php

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    private array $errors = [];

    public function __construct(private readonly array $data)
    {
    }

    private function length(string $value): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }

        $length = preg_match_all('/./us', $value);
        return $length === false ? strlen($value) : $length;
    }

    public function required(string $field, string $label): self
    {
        $value = $this->data[$field] ?? null;

        if ($value === null || (is_string($value) && trim($value) === '')) {
            $this->errors[$field] = "Майдони «{$label}» ҳатмист.";
        }

        return $this;
    }

    public function string(string $field, int $min, int $max, string $label): self
    {
        $value = $this->data[$field] ?? null;

        if ($value === null || $value === '') {
            return $this;
        }

        if (!is_string($value)) {
            $this->errors[$field] = "Майдони «{$label}» бояд матн бошад.";
            return $this;
        }

        $value = trim($value);
        $length = $this->length($value);

        if ($length < $min || $length > $max) {
            $this->errors[$field] = "Майдони «{$label}» бояд аз {$min} то {$max} аломат дошта бошад.";
        }

        return $this;
    }

    public function email(string $field, string $label = 'Email'): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));

        if ($value !== '' && (!filter_var($value, FILTER_VALIDATE_EMAIL) || strlen($value) > 150)) {
            $this->errors[$field] = "Қимати «{$label}» нодуруст аст.";
        }

        return $this;
    }

    public function oneOf(string $field, array $allowed, string $label): self
    {
        $value = $this->data[$field] ?? null;

        if ($value !== null && $value !== '' && !in_array($value, $allowed, true)) {
            $this->errors[$field] = "Қимати «{$label}» иҷозат дода нашудааст.";
        }

        return $this;
    }

    public function integer(string $field, int $min, int $max, string $label): self
    {
        $value = filter_var($this->data[$field] ?? null, FILTER_VALIDATE_INT);

        if ($value === false || $value === null || $value < $min || $value > $max) {
            $this->errors[$field] = "Майдони «{$label}» бояд адади бутуни аз {$min} то {$max} бошад.";
        }

        return $this;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }
}
