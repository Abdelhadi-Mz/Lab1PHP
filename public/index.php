<?php
            declare(strict_types=1);
            ini_set('display_errors', '1');
            error_reporting(E_ALL);
            
            
            function addition($a, $b) {
                return $a + $b;
            }

            
            
            function division(int $a, int $b){
                if ($b === 0) {
                    throw new Exception("Division par zéro interdite");
                }
                return $a / $b;
            }

            try {
                echo division(6, 0);
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
}
            require __DIR__ . '/../src/utils.php';
            
            
            spl_autoload_register(function ($class) {
                require __DIR__ . '/../src/' . $class . '.php';
            });
            
            $p = new Personne();
            
            echo "<br>";
            echo $p->saluer();
            echo addition(5, 10);
            echo "<br>";
            echo bonjour("Student");
            echo $variableNonDefinie;
?>

