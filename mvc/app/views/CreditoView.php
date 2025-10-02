<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Credito</title>
</head>
<body>
    <div>
        <h1>verificacion vista se carga cotrectamente</h1>
        
        <?php if (!empty($errores)): ?>
            <div>
                <h3>werroes de la validacion:</h3>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="/credito/calculo">
            
            <div>
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" 
                       value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>" 
                       placeholder="Ingrese su nombre completo" required>
            </div>

            <div>
                <label for="correo">Correo:</label>
                <input type="email" id="correo" name="correo" 
                       value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>" 
                       placeholder="ejemplo@correo.com" required>
            </div>

            <div>
                <label for="dui">Numero de DUI:</label>
                <input type="text" id="dui" name="dui" 
                       value="<?php echo htmlspecialchars($_POST['dui'] ?? ''); ?>" 
                       placeholder="00000000-0" pattern="[0-9]{8}-[0-9]{1}" required>
                <small>Formato: 12345678-9</small>
            </div>

            <h3>Datos del Credito</h3>
            
            <div>
                <div>
                    <label for="capital">Capital del prestamo$:</label>
                    <input type="number" id="capital" name="capital" 
                           value="<?php echo htmlspecialchars($_POST['capital'] ?? ''); ?>" 
                           step="0.01" min="1" placeholder="10000.00" required>
                </div>

                <div>
                    <label for="tasa_anual">Tasa de interes anual%:</label>
                    <input type="number" id="tasa_anual" name="tasa_anual" 
                           value="<?php echo htmlspecialchars($_POST['tasa_anual'] ?? ''); ?>" 
                           step="0.01" min="0.01" max="100" placeholder="12.50" required>
                </div>

                <div>
                    <label for="plazo_meses">Plazo en meses:</label>
                    <input type="number" id="plazo_meses" name="plazo_meses" 
                           value="<?php echo htmlspecialchars($_POST['plazo_meses'] ?? ''); ?>" 
                           min="1" max="360" placeholder="24" required>
                </div>
            </div>

            <button type="submit">Calculor</button>
        </form>

        <?php if (!empty($datos_cliente) && !empty($datos_credito)): ?>
            <div>
                <h2>Resultados del Calculo</h2>
                
                <div>
                    <h3>Datos del Cliente</h3>
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($datos_cliente['nombre']); ?></p>
                    <p><strong>Correo:</strong> <?php echo htmlspecialchars($datos_cliente['correo']); ?></p>
                    <p><strong>DUI:</strong> <?php echo htmlspecialchars($datos_cliente['dui']); ?></p>
                </div>

                <div>
                    <h3>resumen del credito</h3>
                    <div>
                        <div>
                            <p><strong>capital:</strong> $<?php echo number_format($datos_credito['capital'], 2); ?></p>
                            <p><strong>tasa anual:</strong> <?php echo number_format($datos_credito['tasa_anual'], 2); ?>%</p>
                            <p><strong>tasa mensual:</strong> <?php echo number_format($datos_credito['tasa_mensual'], 4); ?>%</p>
                        </div>
                        <div>
                            <p><strong>plazo:</strong> <?php echo $datos_credito['plazo_meses']; ?> meses</p>
                            <p><strong>cuota mesia;l:</strong> $<?php echo number_format($datos_credito['cuota_mensual'], 2); ?></p>
                            <p><strong>yotal interese:</strong> $<?php echo number_format($datos_credito['total_intereses'], 2); ?></p>
                        </div>
                        <div>
                            <p><strong>Total a pgar:</strong> $<?php echo number_format($datos_credito['total_pagar'], 2); ?></p>
                        </div>
                    </div>
                </div>

                <h3>resultado</h3>
                <table>
                    <thead>
                        <tr>
                            <th>mes</th>
                            <th>cuota Mensual</th>
                            <th>intereses</th>
                            <th>capital Abonado</th>
                            <th>capital Pendiente</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tabla_amortizacion as $fila): ?>
                            <tr>
                                <td><?php echo $fila['mes']; ?></td>
                                <td>$<?php echo number_format($fila['cuota'], 2); ?></td>
                                <td>$<?php echo number_format($fila['intereses'], 2); ?></td>
                                <td>$<?php echo number_format($fila['capital_abonado'], 2); ?></td>
                                <td>$<?php echo number_format($fila['capital_pendiente'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>