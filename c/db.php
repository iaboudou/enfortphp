<?php
function db()
{
    return new PDO(
        "pgsql:host=postgres;port=5432;dbname=renfortphp;client_encoding=UTF8",
        "postgres",
        "ilyassdb",
        [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ERRMODE_EXCEPTION => PDO::ERRMODE_WARNING]
    );
}