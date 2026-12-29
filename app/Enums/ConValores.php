<?php

namespace App\Enums;

trait ConValores
{
    /**
     * Valores en bruto, en el orden en que se declaran los casos.
     *
     * @return list<string>
     */
    public static function valores(): array
    {
        return array_column(self::cases(), 'value');
    }
}
