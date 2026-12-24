<?php
declare(strict_types=1);

/* Adaptador dos endpoints para a dbclass existente no projeto. */
class PortariaDatabase
{
    public function prepare(string $sql): PortariaStatement
    {
        return new PortariaStatement($sql);
    }

    public function query(string $sql): PortariaStatement
    {
        $statement = new PortariaStatement($sql);
        $statement->execute();
        return $statement;
    }
}

class PortariaStatement
{
    private $sql;
    private $rows = array();
    private $position = 0;
    private $affectedRows = 0;

    public function __construct(string $sql)
    {
        $this->sql = $sql;
    }

    public function execute(array $params = array()): bool
    {
        $obj = new dbclass;
        if (!mysqli_set_charset($obj->con, 'utf8mb4')) {
            throw new RuntimeException('Nao foi possivel configurar utf8mb4 na conexao da portaria.');
        }
        $obj->sql = $this->interpolate($obj, $params);
        $command = strtoupper(strtok(ltrim($obj->sql), " \t\r\n"));

        if (in_array($command, array('SELECT', 'SHOW', 'DESCRIBE', 'EXPLAIN'), true)) {
            $obj->query();
            if ($obj->Data) {
                $this->rows[] = $this->associativeRow($obj->Data);
                while ($row = $obj->nextRow()) {
                    $this->rows[] = $this->associativeRow($row);
                }
            }
            $this->affectedRows = count($this->rows);
            $obj->freeResult();
        } else {
            $obj->execute();
            $this->affectedRows = mysqli_affected_rows($obj->con);
        }

        $obj->close();
        return true;
    }

    public function fetch()
    {
        if (!isset($this->rows[$this->position])) {
            return false;
        }
        return $this->rows[$this->position++];
    }

    public function fetchAll(): array
    {
        if ($this->position === 0) {
            $this->position = count($this->rows);
            return $this->rows;
        }
        $rows = array_slice($this->rows, $this->position);
        $this->position = count($this->rows);
        return $rows;
    }

    public function fetchColumn(int $column = 0)
    {
        $row = $this->fetch();
        if ($row === false) {
            return false;
        }
        $values = array_values($row);
        return $values[$column] ?? false;
    }

    public function rowCount(): int
    {
        return $this->affectedRows;
    }

    private function associativeRow(array $row): array
    {
        return array_filter($row, 'is_string', ARRAY_FILTER_USE_KEY);
    }

    private function interpolate(dbclass $obj, array $params): string
    {
        $parts = explode('?', $this->sql);
        if (count($parts) !== count($params) + 1) {
            throw new RuntimeException('Quantidade invalida de parametros SQL.');
        }

        $sql = array_shift($parts);
        foreach ($params as $index => $value) {
            $quoted = $value === null
                ? 'NULL'
                : "'" . mysqli_real_escape_string($obj->con, (string) $value) . "'";
            $sql .= $quoted . $parts[$index];
        }
        return $sql;
    }
}

function db(): PortariaDatabase
{
    static $database = null;
    if ($database === null) {
        $database = new PortariaDatabase;
    }
    return $database;
}
