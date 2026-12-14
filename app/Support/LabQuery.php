<?php

namespace App\Support;

use InvalidArgumentException;

final class LabQuery
{
    private array $tokens;

    public function compile(string $input): array
    {
        if (strlen($input) > 1024 || preg_match('/[^a-zA-Z0-9_,*()=<> \t\r\n]/', $input)) {
            throw new InvalidArgumentException();
        }
        preg_match_all('/[a-z0-9_]+|[(),*<>=]/', strtolower($input), $matches);
        $this->tokens = $matches[0];
        $this->expect('select');
        $fields = [];
        do {
            if (count($fields) >= 6) {
                throw new InvalidArgumentException();
            }
            $fields[] = $this->expression();
        } while ($this->take(','));
        if (count(array_unique($fields)) !== count($fields)) {
            throw new InvalidArgumentException();
        }
        $this->expect('from');
        $this->expect('lab_sales');
        $sql = 'SELECT '.implode(', ', $fields).' FROM lab_sales';
        $bindings = [];
        if ($this->take('where')) {
            $sql .= ' WHERE '.$this->column();
            if ($this->take('is')) {
                $sql .= $this->take('not') ? ' IS NOT NULL' : ' IS NULL';
                $this->expect('null');
            } else {
                $operator = array_shift($this->tokens);
                $number = array_shift($this->tokens);
                if (!in_array($operator, ['=', '<', '>'], true) || !preg_match('/^[0-9]{1,9}$/D', $number ?? '')) {
                    throw new InvalidArgumentException();
                }
                $bindings[] = (int) $number;
                $sql .= ' '.$operator.' ?';
            }
        }
        if ($this->take('group')) {
            $this->expect('by');
            $sql .= ' GROUP BY '.$this->column();
        }
        if ($this->take('order')) {
            $this->expect('by');
            $sql .= ' ORDER BY '.$this->column();
            if ($this->take('desc')) {
                $sql .= ' DESC';
            } else {
                $this->take('asc');
            }
        }
        if ($this->tokens) {
            throw new InvalidArgumentException();
        }

        return [$sql.' LIMIT 200', $bindings];
    }

    private function expression(): string
    {
        foreach (['sum', 'count', 'min', 'max'] as $function) {
            if ($this->take($function)) {
                $this->expect('(');
                $argument = $function === 'count' && $this->take('*') ? '*' : $this->column();
                $this->expect(')');
                return strtoupper($function).'('.$argument.')';
            }
        }

        return $this->column();
    }

    private function column(): string
    {
        $column = array_shift($this->tokens);
        if (!in_array($column, ['id', 'store_id', 'cents'], true)) {
            throw new InvalidArgumentException();
        }

        return $column;
    }

    private function take(string $token): bool
    {
        if (($this->tokens[0] ?? null) !== $token) {
            return false;
        }
        array_shift($this->tokens);
        return true;
    }

    private function expect(string $token): void
    {
        if (!$this->take($token)) {
            throw new InvalidArgumentException();
        }
    }
}
