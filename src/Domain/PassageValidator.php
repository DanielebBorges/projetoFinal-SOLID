<?php
namespace App\Domain;

class PassageValidator
{
    public function validate(string $entry, string $exit, string $type): void
    {

        $valid = ['car', 'truck', 'motorcycle', 'bus', 'carro', 'moto', 'caminhao'];

        if (!in_array($type, $valid)) {
            throw new \Exception("Tipo de veículo inválido: $type");
        }

        if (empty($entry) || empty($exit)) {
            throw new \Exception("Entrada e saída são obrigatórias.");
        }

        $entrada = new \DateTime($entry);
        $saida   = new \DateTime($exit);

        if ($saida <= $entrada) {
            throw new \Exception("A saída deve ser depois da entrada.");
        }
    }
}
