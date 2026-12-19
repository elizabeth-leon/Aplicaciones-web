<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function dinero($v): string { return '$'.number_format((float)$v, 2); }
function csrf(): void { echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
