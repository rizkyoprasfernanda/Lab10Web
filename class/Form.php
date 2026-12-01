<?php

class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = '', $submit = 'Submit Form')
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = 'text', $options = [], $attributes = [])
    {
        $allowed = ['text', 'email', 'password', 'number', 'date', 'textarea', 'select', 'radio', 'checkbox', 'hidden', 'file'];
        if (!in_array($type, $allowed, true)) {
            $type = 'text';
        }

        $this->fields[] = [
            'name' => $name,
            'label' => $label,
            'type' => $type,
            'options' => $options,
            'attributes' => $attributes,
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    private function attributes(array $attributes)
    {
        $html = '';
        foreach ($attributes as $name => $value) {
            if (!preg_match('/^[a-zA-Z_:][a-zA-Z0-9:._-]*$/', $name)) {
                continue;
            }
            if ($value === false || $value === null) {
                continue;
            }
            if ($value === true) {
                $html .= ' ' . $this->e($name);
                continue;
            }
            $html .= ' ' . $this->e($name) . '="' . $this->e($value) . '"';
        }
        return $html;
    }

    public function displayFields(array $values = [])
    {
        foreach ($this->fields as $field) {
            $name = $field['name'];
            $label = $field['label'];
            $type = $field['type'];
            $attributes = $field['attributes'];
            $value = array_key_exists('value', $attributes) ? $attributes['value'] : ($values[$name] ?? '');
            unset($attributes['value']);
            if ($type !== 'checkbox' && $type !== 'radio' && is_array($value)) {
                $value = '';
            }

            if ($type === 'hidden') {
                echo '<input type="hidden" name="' . $this->e($name) . '" value="' . $this->e($value) . '"' . $this->attributes($attributes) . '>';
                continue;
            }

            echo '<label class="field-form">' . $this->e($label);
            if ($type === 'textarea') {
                $rows = $attributes['rows'] ?? 4;
                unset($attributes['rows']);
                echo '<textarea name="' . $this->e($name) . '" rows="' . (int) $rows . '"' . $this->attributes($attributes) . '>' . $this->e($value) . '</textarea>';
            } elseif ($type === 'select') {
                echo '<select name="' . $this->e($name) . '"' . $this->attributes($attributes) . '>';
                foreach ($field['options'] as $optionValue => $optionLabel) {
                    $selected = ((string) $value === (string) $optionValue) ? ' selected' : '';
                    echo '<option value="' . $this->e($optionValue) . '"' . $selected . '>' . $this->e($optionLabel) . '</option>';
                }
                echo '</select>';
            } elseif ($type === 'radio' || $type === 'checkbox') {
                $selectedValues = is_array($value) ? $value : [$value];
                foreach ($field['options'] as $optionValue => $optionLabel) {
                    $checked = in_array((string) $optionValue, array_map('strval', $selectedValues), true) ? ' checked' : '';
                    $inputName = $type === 'checkbox' ? $name . '[]' : $name;
                    echo '<span class="choice"><input type="' . $type . '" name="' . $this->e($inputName) . '" value="' . $this->e($optionValue) . '"' . $checked . $this->attributes($attributes) . '> ' . $this->e($optionLabel) . '</span>';
                }
            } else {
                echo '<input type="' . $this->e($type) . '" name="' . $this->e($name) . '" value="' . $this->e($value) . '"' . $this->attributes($attributes) . '>';
            }
            echo '</label>';
        }
    }

    public function displayForm(array $values = [], array $formAttributes = [])
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $this->attributes($formAttributes) . '>';
        $this->displayFields($values);
        echo '<button type="submit">' . $this->e($this->submit) . '</button>';
        echo '</form>';
    }
}
