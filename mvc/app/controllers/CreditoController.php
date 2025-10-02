<?php

    namespace app\controllers;
    class CreditoController
    {
    
        public function index()
        {
            //return "avla"; 
            return $this->view('CreditoView');
        }
    
        public function view($vista, $data=[])
        {
            extract($data);
            if (file_exists("../app/views/$vista.php")) {
                ob_start();
                include "../app/views/$vista.php";
                $content = ob_get_clean();
                return $content;
            } else {
                echo "vista no encotrada ../app/views/$vista.php"; 
            }
            return "hola desde la pagina Home";
        }

        public function calculo(){
            $errores = [];
            $datos_cliente = [];
            $tabla_amortizacion = [];
            $datos_credito = [];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                //obtener datos del formulario
                $nombre = trim($_POST['nombre'] ?? '');
                $correo = trim($_POST['correo'] ?? '');
                $dui = trim($_POST['dui'] ?? '');
                $capital = floatval($_POST['capital'] ?? 0);
                $tasa_anual = floatval($_POST['tasa_anual'] ?? 0);
                $plazo_meses = intval($_POST['plazo_meses'] ?? 0);

                $errores = $this->validarDatos($nombre, $correo, $dui, $capital, $tasa_anual, $plazo_meses);

                if (empty($errores)) {
                    //calcular credito si no hay errores
                    $datos_cliente = [
                        'nombre' => $nombre,
                        'correo' => $correo,
                        'dui' => $dui
                    ];

                    $resultado_calculo = $this->calcularAmortizacion($capital, $tasa_anual, $plazo_meses);
                    $datos_credito = $resultado_calculo['datos_credito'];
                    $tabla_amortizacion = $resultado_calculo['tabla'];
                }
            }

            //pasar datos a la vista
            $data = [
                'errores' => $errores,
                'datos_cliente' => $datos_cliente,
                'datos_credito' => $datos_credito,
                'tabla_amortizacion' => $tabla_amortizacion
            ];

            return $this->view('CreditoView', $data);
        }

        private function validarDatos($nombre, $correo, $dui, $capital, $tasa_anual, $plazo_meses) {
            $errores = [];

            if (empty($nombre)) {
                $errores[] = "El nombre es obligatorio";
            } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombre)) {
                $errores[] = "El nombre solo debe contener letras y espacios";
            }

            //validar correo electronico
            if (empty($correo)) {
                $errores[] = "El correo es obligatorio";
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $errores[] = "El formato del correo electronico no es valido";
            }

            if (empty($dui)) {
                $errores[] = "El DUI es obligatorio";
            } elseif (!preg_match('/^\d{8}-\d{1}$/', $dui)) {
                $errores[] = "El DUI debe tener el formato 00000000-0";
            }

            if ($capital <= 0) {
                $errores[] = "El capital debe ser mayor a cero";
            }

            if ($tasa_anual <= 0 || $tasa_anual > 100) {
                $errores[] = "La tasa de interes debe estar entre 0.01% y 100%";
            }

            if ($plazo_meses <= 0 || $plazo_meses > 360) {
                $errores[] = "El plazo debe estar entre 1 y 360 meses";
            }

            return $errores;
        }

        private function calcularAmortizacion($capital, $tasa_anual, $plazo_meses) {
            $i = ($tasa_anual / 12) / 100;
            
            $cuota_mensual = $capital * ($i * pow(1 + $i, $plazo_meses)) / (pow(1 + $i, $plazo_meses) - 1);
            
            $capital_pendiente = $capital;
            $tabla = [];
            $total_intereses = 0;

            for ($mes = 1; $mes <= $plazo_meses; $mes++) {
                $intereses = $capital_pendiente * $i;
                
                $capital_abonado = $cuota_mensual - $intereses;
                
                $capital_pendiente = $capital_pendiente - $capital_abonado;
                
                $total_intereses += $intereses;

                $tabla[] = [
                    'mes' => $mes,
                    'cuota' => $cuota_mensual,
                    'intereses' => $intereses,
                    'capital_abonado' => $capital_abonado,
                    'capital_pendiente' => max(0, $capital_pendiente) //evitar valores negativos por redondeo
                ];
            }

            $datos_credito = [
                'capital' => $capital,
                'tasa_anual' => $tasa_anual,
                'tasa_mensual' => $i * 100,
                'plazo_meses' => $plazo_meses,
                'cuota_mensual' => $cuota_mensual,
                'total_intereses' => $total_intereses,
                'total_pagar' => $capital + $total_intereses
            ];

            return [
                'datos_credito' => $datos_credito,
                'tabla' => $tabla
            ];
        }
    }
?>