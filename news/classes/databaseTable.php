<?php
class databaseTable{
    public function __construct(public $pdo, 
                                public $table, 
                                public $primaryKey) {}
    public function findBy($field, $value){
        $query = ('SELECT * FROM ' . $this->table . ' WHERE ' . $field . ' = :value ');
        if ($this->table === 'article') {
            $query .= ('ORDER BY date DESC');
        }
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['value' => $value]);
        return $stmt->fetchAll();
    }
    public function find(){
        $stmt = $this->pdo->prepare('SELECT * FROM ' . $this->table);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function save($record) {
        if (empty($record[$this->primaryKey])) {
        unset($record[$this->primaryKey]);
        }
        try {
        $this->insert($record);
        }
        catch (Exception $e) {
        $this->update($record);
        }
        }
    public function insert($values){

        $query = 'INSERT INTO ' . $this->table . ' (';
        $keys = array_keys($values);
        $query .= implode(',', $keys);
        $query .= ') VALUES (';

        $keysWithColon = implode(', :', $keys);

        $query .= ':' . $keysWithColon . ')';
        $stmt = $this->pdo->prepare($query);

        $stmt->execute($values);
    }

    public function update($record){
        $query = 'UPDATE ' . $this->table . ' SET ';
    
        $parameters = [];
    
        foreach ($record as $key => $value) {
            if ($key != $this->primaryKey) {
                $parameters[] = $key . ' = :' . $key;
            }
        }
        $query .= implode(', ', $parameters);
        $query .= ' WHERE ' . $this->primaryKey . ' = :' . $this->primaryKey;
    
        $record[$this->primaryKey] = $record[$this->primaryKey] ?? null;
    
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($record);
    }

    public function delete($field, $value){
        $stmt = $this->pdo->prepare('DELETE FROM ' . $this->table . ' WHERE ' . $field . ' = :value');
        $stmt->execute(['value' => $value]);
    }
}
