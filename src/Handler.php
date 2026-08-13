<?php
namespace LabQa;

class Handler
{
    public function handle(array $payload): array
    {
        return array_map('trim', $payload);
    }
}
