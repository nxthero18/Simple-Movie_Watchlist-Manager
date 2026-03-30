<?php
// Consolidated utility functions
function sanitizeInput($data) {
    return htmlspecialchars(trim($data));
}

function validatePhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return strlen($phone) === 10 ? $phone : false;
}

function showMessage($message, $type = 'success') {
    return "<div class='{$type}-message'>" . sanitizeInput($message) . "</div>";
}

function renderCourseOptions($selected = '') {
    $courses = [
        '' => 'Select a course',
        'Computer Science' => 'Computer Science',
        'Information Technology' => 'Information Technology',
        'Software Engineering' => 'Software Engineering',
        'Data Science' => 'Data Science',
        'Cybersecurity' => 'Cybersecurity',
        'Business Administration' => 'Business Administration',
        'Engineering' => 'Engineering',
        'Mathematics' => 'Mathematics',
        'Other' => 'Other'
    ];
    
    $options = '';
    foreach ($courses as $value => $label) {
        $selectedAttr = ($selected === $value) ? 'selected' : '';
        $options .= "<option value='" . sanitizeInput($value) . "' {$selectedAttr}>" . sanitizeInput($label) . "</option>";
    }
    return $options;
}
?>
