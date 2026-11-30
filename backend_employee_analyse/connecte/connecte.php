<?php
function connectdatabase(){
     return new PDO(
        'mysql:host=localhost;dbname=employee_analyse_systeme;charset=utf8',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}
?>