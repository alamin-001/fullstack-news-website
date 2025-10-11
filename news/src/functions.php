<?php
function findBy($pdo, $table, $field, $value) {
    $query = ('SELECT * FROM ' . $table . ' WHERE ' . $field . ' = :value ');
    if ($table === 'article') {
        $query .= ('ORDER BY date DESC');
    }
    $stmt = $pdo->prepare($query);
    $stmt->execute(['value' => $value]);
    return $stmt->fetchAll();

}
function find($pdo,$table){
    $stmt = $pdo->prepare('SELECT * FROM ' . $table);
    $stmt->execute();
    return $stmt->fetchAll();
}

function save($pdo, $table, $record, $primaryKey) {
    if (!isset($record[$primaryKey]) ||$record[$primaryKey] == '') {
        unset($record[$primaryKey]);
    }           
    try {
        insert($pdo, $table, $record);
    } catch (Exception) {
        update($pdo, $table, $record, $primaryKey);
    }
}   

function insert($pdo, $table, $values){

    $query = 'INSERT INTO ' . $table . ' (';
    $keys = array_keys($values);
    $query .= implode(',', $keys);
    $query .= ') VALUES (';

    $keysWithColon = implode(', :', $keys);

    $query .= ':' . $keysWithColon . ')';
    $stmt = $pdo->prepare($query);

    $stmt->execute($values);

}

function update($pdo, $table, $record, $primaryKey) {
    $query = 'UPDATE ' . $table . ' SET ';
    
    $parameters = [];

    foreach ($record as $key => $value) {
        if ($key != $primaryKey) {
            $parameters[] = $key . ' = :' .$key;
        }
    }
    $query .= implode(', ', $parameters);
    $query .= ' WHERE ' . $primaryKey . ' = :'.$primaryKey;

    $stmt = $pdo->prepare($query);
    $stmt->execute($record);

 }

function delete($pdo, $table, $field, $value) {
    $stmt = $pdo->prepare('DELETE FROM ' . $table . ' WHERE ' . $field . ' = :value');
    $stmt->execute(['value' => $value]);
}



function loadTemplate($templateName, $templateVars){
    
    extract($templateVars);

    ob_start();
    
    require $templateName;
    
    return ob_get_clean();
}
