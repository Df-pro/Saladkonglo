<?php
declare(strict_types=1);

function connectStore(array $conf): PDO {
    return new PDO("mysql:host={$conf['host']};port={$conf['port']};dbname={$conf['database']};charset=utf8mb4",
        $conf['user'], $conf['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false
        ]);
}

function sql(string $statement, array $params=[]): PDOStatement {
    global $db;
    $s=$db->prepare($statement);
    $s->execute($params);
    return $s;
}

function lengthOf(string $text): int {
    $n=preg_match_all('/./us',$text);
    if ($n===false) throw new InvalidArgumentException('Teks tidak valid.');
    return $n;
}

function goodPassword(string $password): bool {
    return !str_contains($password,"\0") && strlen($password)<=72 && lengthOf($password)>=10;
}

function hashPassword(string $password): string {
    return password_hash($password,PASSWORD_BCRYPT,['cost'=>12]);
}

const PHOTOS=__DIR__.'/upload/menu/';
