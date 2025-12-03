<?php

class Socio extends Persona {
    public DateTime $fechaAlta;
    public bool $activo;

    function __construct($id, $nombre, $email, $fechaAlta, $activo=true) {
        parent::__construct($id, $nombre, $email);
        $this->fechaAlta = $fechaAlta;
        $this->activo = $activo;
    }

    function getRol(): string {
        return "Socio";
    }

    function antiguedad(): int {
        $mesesDesdeFechaAlta = 0;
        // WIP ...

        return $mesesDesdeFechaAlta;
    }

    function estaActivo(): bool {
        return $this->activo;
    }

    function darDeBaja(): void {
        $this->activo = false;
    }

    // WIP:
    function guardar(): bool {
        $seHaGuardado = false;

        // INSERT o UPDATE en tabla socios (falta controlar si es insert o update)
        try {
            $pdo = conectar("localhost", 3306, "socios", "usuario", "1234");

            $sql = "INSERT INTO socios (nombre, email) VALUES (?, ?)"; // ???
            $consulta = $pdo->prepare($sql);
            $consulta->execute([$this->nombre, $this->email]);

            $seHaGuardado = true;

        } catch (Exception $e) {
            echo "Error al intentar guardar socio: " . $e->getMessage();
        }

        return $seHaGuardado;
    }

    static function buscarPorEmail(string $emailIntroducido): ?Socio {
        $socioEnCuestion = null;

        try {
            $pdo = conectar("localhost", 3306, "socios", "usuario", 1234);

            $sql = "SELECT * FROM socios WHERE email = ?";
            $consulta = $pdo->prepare($sql);
            $consulta->execute([$emailIntroducido]);

            $socioEnCuestion = $consulta->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            echo "Error al buscarPorEmail(): " . $e->getMessage();
        }

        return $socioEnCuestion;
    } 

}