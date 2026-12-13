<?php
// Class Form sederhana dari Praktikum 10
class Form
{
    private $fields = [];
    private $action;
    private $submit = "Simpan";

    public function __construct($action = "", $submit = "Simpan")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $value = "")
    {
        $this->fields[] = compact("name", "label", "type", "value");
    }

    public function displayForm()
    {
        echo '<form method="post" action="' . htmlspecialchars($this->action, ENT_QUOTES, "UTF-8") . '">';
        foreach ($this->fields as $f) {
            $n = htmlspecialchars($f["name"], ENT_QUOTES, "UTF-8");
            $l = htmlspecialchars($f["label"], ENT_QUOTES, "UTF-8");
            $v = htmlspecialchars($f["value"], ENT_QUOTES, "UTF-8");
            echo "<p><label>$l</label><br>";
            if ($f["type"] === "textarea") {
                echo "<textarea name=\"$n\" rows=\"6\" required>$v</textarea></p>";
            } else {
                echo "<input type=\"{$f['type']}\" name=\"$n\" value=\"$v\" required></p>";
            }
        }
        echo '<button type="submit">' . htmlspecialchars($this->submit, ENT_QUOTES, "UTF-8") . '</button></form>';
    }
}
