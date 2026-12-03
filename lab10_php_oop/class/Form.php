<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attrs: required (bool), default (nilai awal), placeholder (string)
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attrs" => $attrs
        ];
    }

    // Nilai yang ditampilkan kembali (data edit / input sebelumnya)
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    // Pesan error per field: ["nama_field" => "pesan"]
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function value($field)
    {
        $n = $field["name"];
        if (array_key_exists($n, $this->values)) return $this->values[$n];
        return $field["attrs"]["default"] ?? ($field["type"] === "checkbox" ? [] : "");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        if (function_exists('csrf_token')) {
            echo '<input type="hidden" name="_token" value="' . $this->e(csrf_token()) . '">';
        }
        echo '<table>';
        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $val   = $this->value($field);
            $req   = !empty($field["attrs"]["required"]) ? ' required' : '';
            $ph    = isset($field["attrs"]["placeholder"])
                     ? ' placeholder="' . $this->e($field["attrs"]["placeholder"]) . '"' : '';

            echo '<tr><td><label>' . $this->e($field["label"])
                . (!empty($field["attrs"]["required"]) ? ' *' : '')
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . $ph . '>'
                        . $this->e($val) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name . '" value="'
                            . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $val = is_array($val) ? $val : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $val), true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="'
                            . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    // password tidak pernah ditampilkan kembali
                    echo '<input type="password" name="' . $name . '"' . $req . $ph . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . $ph . '>';
            }

            if (!empty($this->errors[$field["name"]])) {
                echo '<br><small style="color:#c00">' . $this->e($this->errors[$field["name"]]) . '</small>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
