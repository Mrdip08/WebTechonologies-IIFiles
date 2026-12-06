<?php
namespace College {
    class Student {
        public function info(): string { return 'Student class from College namespace'; }
    }
}
namespace App {
    $student = new \College\Student();
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Q44 Namespaces</title></head><body>';
    echo '<h1>Question 44: Namespaces</h1><p>Demonstrate namespaces by creating and accessing classes from different namespaces.</p>';
    echo htmlspecialchars($student->info());
    echo '</body></html>';
}
