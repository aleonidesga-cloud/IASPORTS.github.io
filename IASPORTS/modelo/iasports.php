<?php
class iasports {
    public $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "Ale", "Yogui123&", "iasportU");
        if($this->conn->connect_error){
            die("Error de conexión: ".$this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function altaSocio($nombre, $usuario, $correo, $password, $edad, $sexo, $altura, $peso, $objetivo){
        // Validar duplicados
        $sqlCheck = "SELECT id FROM usuarios WHERE correo=? OR usuario=? LIMIT 1";
        $stmtCheck = $this->conn->prepare($sqlCheck);
        $stmtCheck->bind_param("ss", $correo, $usuario);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();

        if($resultCheck->num_rows > 0){
            echo "El correo o usuario ya está registrado.";
            return false;
        }

        // Insertar usuario
        $sql = "INSERT INTO usuarios (nombre, usuario, correo, password, edad, sexo, altura, peso, objetivo, fecha_registro) VALUES (?,?,?,?,?,?,?,?,?,NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssisdds", $nombre, $usuario, $correo, $password, $edad, $sexo, $altura, $peso, $objetivo);

        if(!$stmt->execute()){
            echo "Error al registrar usuario: ".$stmt->error;
            return false;
        }

        return true;
    }

    public function bajaSocio($id) {
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if($stmt->execute()) {
            return "Usuario eliminado correctamente";
        }else{
            return "Error al eliminar usuario: ". $stmt->error;
        }
    }

    public function modificarSocio($id, $nombre, $usuario, $correo, $edad, $sexo, $altura, $peso, $objetivo) {
        $sql = "UPDATE usuarios SET
                nombre=?, usuario=?, correo=?, edad=?, sexo=?, altura=?, peso=?, objetivo=?
                WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        if(!$stmt){
            return "Datos actualizados correctamente";
        }
        $stmt->bind_param("sssisiisi",$nombre, $usuario, $correo, $edad, $sexo, $altura, $peso, $objetivo, $id);

        if($stmt->execute()){
            $stmt->close();
            return "Datos actualizados correctamente";
        }else{
            $err = "Error al actualizar: " . $stmt->error;
            $stmt->close();
            return $err;
        }
    }

    public function consultarSocio($id){
        $sql = "SELECT * FROM usuarios WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows > 0){
            return $result->fetch_assoc();
        } else {
            return null;
        }
    }

    public function agregarDieta($nombre, $descripcion, $calorias) {
        $sql = "INSERT INTO dietas (nombre_dieta, descripcion, calorias_diarias)
                VALUES (?,?,?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $nombre, $descripcion, $calorias);
        return $stmt->execute();
    }

    public function obtenerDietas() {
        return $this->conn->query("SELECT * FROM dietas");
    }


    /* =======================
          EJERCICIOS
    ======================= */

    public function agregarEjercicio($nombre, $descripcion, $categoria, $calorias, $duracion) {
        $sql = "INSERT INTO ejercicios (nombre, descripcion, categoria, calorias_quemadas, duracion_min)
                VALUES (?,?,?,?,?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssii", $nombre, $descripcion, $categoria, $calorias, $duracion);
        return $stmt->execute();
    }

    public function obtenerEjercicios() {
        return $this->conn->query("SELECT * FROM ejercicios");
    }


    /* =======================
            PROGRESO
    ======================= */

    public function registrarProgreso($usuario_id, $peso, $imc, $grasa, $cintura) {
        $sql = "INSERT INTO progreso (usuario_id, peso, imc, grasa_corporal, medida_cintura)
                VALUES (?,?,?,?,?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("idddd", $usuario_id, $peso, $imc, $grasa, $cintura);
        return $stmt->execute();
    }

    public function obtenerProgreso($usuario_id) {
        $sql = "SELECT * FROM progreso WHERE usuario_id=? ORDER BY fecha_registro DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        return $stmt->get_result();
    }


    /* =======================
          MEMBRESÍAS
    ======================= */

    public function agregarMembresia($tipo, $precio, $duracion) {
        $sql = "INSERT INTO membresias (tipo, precio, fecha_inicio, fecha_fin, estado)
                VALUES (?,?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL ? DAY), 'activa')";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sdi", $tipo, $precio, $duracion);
        return $stmt->execute();
    }

    public function obtenerMembresias() {
        return $this->conn->query("SELECT * FROM membresias");
    }
}
?>
