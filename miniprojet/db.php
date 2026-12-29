<?php

function db()
{
    return new PDO("pgsql:host=postgres;port=5432;dbname=renfortphp", "postgres", "ilyassdb");
}