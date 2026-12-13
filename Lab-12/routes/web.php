<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/students', function () {
    $students = DB::table('students')->get();

    $output = '<h1>Students Table</h1>';
    $output .= '<table border="1" cellpadding="8">';
    $output .= '<tr><th>ID</th><th>Name</th><th>Email</th><th>Percentage</th></tr>';

    foreach ($students as $student) {
        $output .= '<tr>';
        $output .= '<td>' . $student->id . '</td>';
        $output .= '<td>' . $student->name . '</td>';
        $output .= '<td>' . $student->email . '</td>';
        $output .= '<td>' . $student->percentage . '</td>';
        $output .= '</tr>';
    }

    $output .= '</table>';
    return $output;
});
