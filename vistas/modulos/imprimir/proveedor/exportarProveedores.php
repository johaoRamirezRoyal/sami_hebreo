<?php
date_default_timezone_set('America/Bogota');
require_once CONTROL_PATH . 'Session.php';
$objss = new Session;
$objss->iniciar();
if (!$_SESSION['rol']) {
    $salir = new Session;
    $salir->iniciar();
    $salir->outsession();
    header('Location:../../login?er=' . base64_encode('2'));
    exit();
}

require_once LIB_PATH . 'PhpSpreadsheet' . DS . 'vendor' . DS . 'autoload.php';
require_once CONTROL_PATH . 'proveedor' . DS . 'ControlProveedor.php';
require_once CONTROL_PATH . 'permisos' . DS . 'ControlPermisos.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (!ControlPermisos::singleton_permisos()->permisosUsuarioControl(47, $_SESSION['rol'])) {
    exit('Sin permisos');
}

$instancia = ControlProveedor::singleton_proveedor();
$datos     = $instancia->filtrarProveedoresControl($_GET);

$spreadsheet = new Spreadsheet();
$sheet       = $spreadsheet->getActiveSheet()->setTitle('Proveedores');

$cabecera = array('FECHA INGRESO', 'RAZON SOCIAL', 'IDENTIFICACION', 'TELEFONO', 'CORREO', 'DIRECCION', 'CIUDAD', 'CONTACTO', 'TELEFONO CONTACTO', 'DETALLE PRODUCTO', 'EVALUACION ' . date('Y'));
$sheet->fromArray($cabecera, null, 'A1');
$sheet->getStyle('A1:K1')->getFont()->setBold(true);

$fila = 2;
foreach ($datos as $p) {
    $sheet->fromArray(array(
        $p['fecha_ingreso'], $p['razon_social'], $p['num_identificacion'], $p['telefono'],
        $p['correo'], $p['direccion'], $p['ciudad'], $p['contacto'], $p['telefono_contacto'],
        $p['detalle_producto'], $p['estado_eval'],
    ), null, 'A' . $fila++);
}
foreach (range('A', 'K') as $c) {
    $sheet->getColumnDimension($c)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Proveedores_' . date('Y-m-d') . '.xlsx"');
(new Xlsx($spreadsheet))->save('php://output');
