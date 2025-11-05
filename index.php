<?php
include "database.php";
$obj = new database();

$obj->insert('students',[
    'ID' => '6',
    'student_name' => 'ram kumar',
    'age' => '20',
    'City' => 'goa'
]);






?>