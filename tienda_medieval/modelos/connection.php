<?php
class connection {
    protected $conn; // tipo de dato PDO
    private $configfile = "conf.json"; // Ruta al archivo del json
    private static $instace = null; // propiedad para almacenar la instancia única de la clase

//el constructor es privado para evitar llamarlo desde fuera de ella para no interferir con instancia 
    private function __construct(){ $this->makeConnection(); } 

    public static function getInstance() {
        if (self::$instace === null) {  // Verificar si la instancia ya existe
            self::$instace = new self(); // Crear una nueva instancia si no existe
        }
        return self::$instace; // Devolver la instancia existente o recién creada
    }

    private function makeConnection() {

            try {
            if (!file_exists($this->configfile)) { // Verificar si el json existe
                throw new Exception("Archivo de configuración no encontrado."); // Lanzar una excepción si el archivo no existe
            }

            $configdata = file_get_contents($this->configfile); // Leer el contenido del archivo
            $c = json_decode($configdata, true); // Decodificar el JSON a un array asociativo
            $dsn = "mysql:host=" . $c['host'] . ";dbname=" . $c['db']; // Construir el DSN para la conexión PDO
            $this->conn = new PDO($dsn, $c['username'], $c['password']); // Crear la conexión PDO
        }
        catch (PDOException $e) {
    
            echo "<b>Mensaje:</b> " . $e->getMessage() . "<br>"; // Mostrar el mensaje de error
            echo "<b>Código de error MySQL:</b> " . $e->getCode() . "<br>"; // Mostrar el código de error MySQL
        }
        
        catch (Exception $e) {

            echo "Error de sistema: " . $e->getMessage(); // Mostrar el mensaje de error de sistema
        } 
    }

    public function getconn() {
        return $this->conn; // Método para obtener la conexión PDO
    }

    public function __destruct() {
        $this->conn = null; // Cerrar la conexión al destruir la instancia
    }
} 
