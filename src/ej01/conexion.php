<?php

/**
 * **Credenciales:**
 * - Host: `localhost`
 * - Puerto: `3307` (Á: o bien 3306)
 * - BD: `biblioteca`
 * - Usuario: `estudiante`
 * - Password: `estudiante123`
 */

// PARTE A
conectar("localhost", 3306, "biblioteca", "estudiante", "estudiante123");

function conectar($host, $puerto, $nombre_db, $usuario, $contrasena) {
    try {
        $dsn = "mysql:host=$host;
            port=$puerto;
            dbname=$nombre_db;
            charset=utf8mb4;";
        
        $pdo = new PDO($dsn, $usuario, $contrasena);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        echo `Conexión correcta`;

        return $pdo;
    } catch (Exception $e) {
        echo `Error de conexión: ` . $e->getMessage();
        die();
    }
}

// PARTE B
class Libro {
    static public int $recuentoID = 0;
    public private(set) int $id; // Solo lectura
    public string $titulo;
    public int $autorID;
    public int $generoID;
    public string $isbn;
    public int $ejemplares {
        set(int $numero) {
            if ($numero < 0) {
                throw new Error ("El número de ejemplares totales debe ser de 0 como mínimo");
            }
        }
    }
    public int $disponibles {
        set(int $numero) {
            if ($numero > $this->ejemplares) {
                throw new Error("El número de ejemplares disponibles no puede ser superior al total de ejemplares");
            }
        }
    }

    function __construct($titulo, $autorID, $generoID, $isbn, $ejemplares=0, $disponibles=0) {
        $this->id = $this->recuentoID;
        $this->recuentoID++;

        $this->titulo = trim($titulo); // Sin espacios inicio/fin
        $this->autorID = $autorID;
        $this->generoID = $generoID;
        $this->isbn = $isbn;
        
        if ($ejemplares < 0) {
            throw new Error("El número de ejemplares en total debe ser de 0 como mínimo");
        } else {
            $this->ejemplares = $ejemplares;
        }
        
        if ($disponibles > $this->ejemplares) {
            throw new Error("El número de ejemplares disponibles no puede ser superior al total de ejemplares");
        } else {
            $this->disponibles = $disponibles;
        }
    }

    function estaDisponible(): bool {
        if ($this->disponibles > 0) return true;
        else return false;
    }

    function prestar(): bool {
        if ($this->disponibles >= 1) {
            $this->disponibles--;
            return true;
        } else {
            return false;
        }
    }

    function devolver(): bool {
        if ($this->disponibles + 1 <= $this->ejemplares) {
            $this->disponibles++;
            return true;
        } else {
            return false;
        }
    }

    function toArray(): array {
        // Devolver array asociativo con todas las propiedades
        $nuevoArray = [
            "id" => $this->id,
            "titulo" => $this->titulo,
            "autorID" => $this->autorID,
            "generoID" => $this->generoID,
            "isbn" => $this->isbn,
            "ejemplares" => $this->ejemplares,
            "disponibles" => $this->disponibles
        ];
        return $nuevoArray; 
    }

    static function buscarPorId(int $id): ?Libro {
        $libro = null;
        
        try {
            // Conectar y poner modo errores
            $pdo = conectar("localhost", 3306, "biblioteca", "estudiante", "estudiante123");

            /*
             * Preparar consulta
             * 
             * ->query está bien cuando no le especificamos cosas; pero, si sí, hay riesgo de inyección.
             * Mejor primero preparar la consulta con ->prepare y luego ejecutarla con ->execute.
             * 
             * Si es una consulta sin especificaciones:
             * $stmt = $pdo->prepare("SELECT * FROM tabla");
             * $stmt->execute();
             * 
             * Si es una consulta con especificaciones:
             * $stmt = $pdo->prepare("SELECT * FROM tabla WHERE id = ?");
             * $stmt->execute([$dato_que_sustituira_a_?]);
             */

            $sql = "
                SELECT * FROM biblioteca WHERE id = ?
            "; // Con ? le voy diciendo que voy a meter algo después
            $consulta = $pdo->prepare($sql);

            // Ejecutar
            $consulta->execute([$id]); // Especifico lo que va a ser "?": $id

            $libro = $consulta->fetch(PDO::FETCH_ASSOC); // Mejor siempre asociativo

        } catch (Exception $e) {
            echo "Error al ejecutar el método buscarPorID(): " . $e->getMessage();
        }

        return $libro;
    }

    static function buscarTodos(): array {
        $arrayLibros = [];

        try {
            // Conectar y poner modo errores
            $pdo = conectar("localhost", 3306, "biblioteca", "estudiante", "estudiante123");

            // Preparar consulta
            $sql = "SELECT * FROM biblioteca";
            $consulta = $pdo->query($sql);

            // Ejecutar: obtener todos
            $arrayLibros = $consulta->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            echo "Error al ejecutar buscarTodos(): " . $e->getMessage();
        }

        return $arrayLibros;
    }

}