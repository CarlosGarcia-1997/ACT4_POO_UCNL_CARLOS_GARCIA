<?php

/**
 * INTERFAZ: Inventariable
 * Define un contrato obligatorio que especifica qué métodos debe implementar
 * cualquier producto dentro del sistema, garantizando un comportamiento uniforme.
 */
interface Inventariable {
    public function calcularPrecioFinal(): float;
    public function obtenerDetalles(): string;
}

/**
 * CLASE ABSTRACTA: Producto
 * Sirve como clase base (padre) para todos los tipos de productos.
 * No se puede instanciar directamente; agrupa atributos y lógica común
 * e implementa la interfaz Inventariable.
 */
abstract class Producto implements Inventariable {
    // Atributos protegidos (protected) para que las clases hijas puedan acceder a ellos
    protected string $id;
    protected string $nombre;
    protected float $precioBase;
    protected int $stock;

    // Constructor de la clase base
    public function __construct(string $id, string $nombre, float $precioBase, int $stock) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precioBase = $precioBase;
        $this->stock = $stock;
    }

    // Métodos getters comunes heredados por todas las subclases
    public function getId(): string { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getPrecioBase(): float { return $this->precioBase; }
    public function getStock(): int { return $this->stock; }

    /**
     * Método común que calcula el valor total en almacén usando el precio final
     * (aprovecha el polimorfismo llamando a calcularPrecioFinal() de cada subclase).
     */
    public function obtenerValorInventario(): float {
        return $this->calcularPrecioFinal() * $this->stock;
    }

    /**
     * MÉTODO ABSTRACTO:
     * Obliga a todas las subclases a definir su propia categoría.
     */
    abstract public function obtenerCategoria(): string;
}

/**
 * CLASE DERIVADA (Subclase 1): Electronico
 * Hereda de Producto y añade propiedades específicas de tecnología.
 */
class Electronico extends Producto {
    private int $mesesGarantia;

    public function __construct(string $id, string $nombre, float $precioBase, int $stock, int $mesesGarantia) {
        // Llamada al constructor de la clase padre (Herencia)
        parent::__construct($id, $nombre, $precioBase, $stock);
        $this->mesesGarantia = $mesesGarantia;
    }

    public function obtenerCategoria(): string {
        return "Electrónico";
    }

    // Polimorfismo: Los electrónicos suman 16% de IVA
    public function calcularPrecioFinal(): float {
        return $this->precioBase * 1.16;
    }

    // Polimorfismo: Detalles específicos del producto electrónico
    public function obtenerDetalles(): string {
        return "Garantía oficial de {$this->mesesGarantia} meses. Incluye 16% de IVA.";
    }
}

/**
 * CLASE DERIVADA (Subclase 2): Alimento
 * Hereda de Producto y añade control de caducidad.
 */
class Alimento extends Producto {
    private string $fechaCaducidad;

    public function __construct(string $id, string $nombre, float $precioBase, int $stock, string $fechaCaducidad) {
        parent::__construct($id, $nombre, $precioBase, $stock);
        $this->fechaCaducidad = $fechaCaducidad;
    }

    public function obtenerCategoria(): string {
        return "Alimento";
    }

    // Polimorfismo: Los alimentos están exentos de IVA y tienen 10% de descuento
    public function calcularPrecioFinal(): float {
        return $this->precioBase * 0.90;
    }

    // Polimorfismo: Detalles específicos del alimento
    public function obtenerDetalles(): string {
        return "Caducidad: {$this->fechaCaducidad}. Exento de IVA (10% desc. aplicado).";
    }
}

/**
 * CLASE DERIVADA (Subclase 3): Ropa
 * Hereda de Producto y añade talla y material.
 */
class Ropa extends Producto {
    private string $talla;
    private string $material;

    public function __construct(string $id, string $nombre, float $precioBase, int $stock, string $talla, string $material) {
        parent::__construct($id, $nombre, $precioBase, $stock);
        $this->talla = $talla;
        $this->material = $material;
    }

    public function obtenerCategoria(): string {
        return "Ropa";
    }

    // Polimorfismo: La ropa suma 16% de IVA pero aplica 5% de descuento de temporada
    public function calcularPrecioFinal(): float {
        return ($this->precioBase * 1.16) * 0.95;
    }

    // Polimorfismo: Detalles específicos de la prenda
    public function obtenerDetalles(): string {
        return "Talla: {$this->talla} | Material: {$this->material}. IVA + 5% desc. temporada.";
    }
}
?>