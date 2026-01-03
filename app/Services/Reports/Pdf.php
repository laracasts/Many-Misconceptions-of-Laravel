<?php

namespace App\Services\Reports;

class PDF {
    public static function loadView(string $view, array $arguments): self {
        return new PDF();
    }

    public function save(): string {
        return 'path_to_report';
    }
}