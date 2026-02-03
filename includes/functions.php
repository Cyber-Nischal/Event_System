<?php
// This function escapes HTML to prevent XSS attacks
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
// No closing tag here - this prevents invisible spaces from breaking your login