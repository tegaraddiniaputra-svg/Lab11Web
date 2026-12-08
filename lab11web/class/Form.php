<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit = "Submit";
    private $enctype = "";

    public function __construct($action = "", $submit = "Submit", $enctype = "")
    {
        $this->action  = $action;
        $this->submit  = $submit;
        $this->enctype = $enctype;
    }

    public function addField($name, $label, $type = "text", $value = "", $options = [], $required = false)
    {
        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "value"    => $value,
            "options"  => $options,
            "required" => $required,
        ];
    }

    public function displayForm()
    {
        $enc = $this->enctype ? ' enctype="' . htmlspecialchars($this->enctype, ENT_QUOTES, "UTF-8") . '"' : '';
        echo '<form action="' . htmlspecialchars($this->action, ENT_QUOTES, "UTF-8") . '" method="POST"' . $enc . ' class="app-form">';
        foreach ($this->fields as $f) {
            $name  = htmlspecialchars($f["name"], ENT_QUOTES, "UTF-8");
            $label = htmlspecialchars($f["label"], ENT_QUOTES, "UTF-8");
            $val   = htmlspecialchars((string)$f["value"], ENT_QUOTES, "UTF-8");
            $req   = $f["required"] ? " required" : "";

            echo '<div class="form-group">';
            echo '<label for="' . $name . '">' . $label . '</label>';

            if ($f["type"] === "select") {
                echo '<select name="' . $name . '" id="' . $name . '"' . $req . '>';
                foreach ($f["options"] as $optVal => $optLabel) {
                    $selected = ((string)$optVal === (string)$f["value"]) ? " selected" : "";
                    echo '<option value="' . htmlspecialchars((string)$optVal, ENT_QUOTES, "UTF-8") . '"' . $selected . '>'
                        . htmlspecialchars((string)$optLabel, ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select>';
            } elseif ($f["type"] === "file") {
                echo '<input type="file" name="' . $name . '" id="' . $name . '"' . $req . '>';
            } else {
                $type = htmlspecialchars($f["type"], ENT_QUOTES, "UTF-8");
                echo '<input type="' . $type . '" name="' . $name . '" id="' . $name . '" value="' . $val . '"' . $req . '>';
            }

            echo '</div>';
        }
        echo '<button type="submit" class="btn btn-primary">' . htmlspecialchars($this->submit, ENT_QUOTES, "UTF-8") . '</button>';
        echo '</form>';
    }
}
