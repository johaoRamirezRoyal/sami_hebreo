<?php
require_once CONTROL_PATH . 'Session.php';
$objss = new Session;
$objss->iniciar();
if (!$_SESSION['rol']) {
	$er    = '2';
	$error = base64_encode($er);
	$salir = new Session;
	$salir->iniciar();
	$salir->outsession();
	header('Location:../login?er=' . $error);
	exit();
}
include_once VISTA_PATH . 'cabeza.php';
include_once VISTA_PATH . 'navegacion.php';
require_once CONTROL_PATH . 'proveedor' . DS . 'ControlProveedor.php';

$instancia = ControlProveedor::singleton_proveedor();

$filtros = array(
	'buscar' => $_GET['buscar'] ?? '',
	'desde'  => $_GET['desde'] ?? '',
	'hasta'  => $_GET['hasta'] ?? '',
	'estado' => $_GET['estado'] ?? '',
);
$datos_proveedor = $instancia->filtrarProveedoresControl($filtros);

$permisos = $instancia_permiso->permisosUsuarioControl(47, $perfil_log);
if (!$permisos) {
	include_once VISTA_PATH . 'modulos' . DS . '403.php';
	exit();
}

// Promedio de las evaluaciones del año actual (escala 1-5)
$evaluados_anio     = $instancia->mostrarEvaluadosAnioControl();
$promedio_evaluados = (count($evaluados_anio) > 0) ? array_sum(array_column($evaluados_anio, 'total')) / count($evaluados_anio) : 0;
?>
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-12">
			<div class="card shadow-sm mb-4">
				<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
					<h4 class="m-0 font-weight-bold text-hebreo">
						<a href="<?=BASE_URL?>compras/index" class="text-decoration-none">
							<i class="fa fa-arrow-left text-hebreo"></i>
						</a>
						&nbsp;
						Proveedores
					</h4>
					<div class="btn-group">
						<a href="<?=BASE_URL?>proveedor/registro" class="btn btn-hebreo btn-sm">
							<i class="fa fa-plus"></i>
							&nbsp;
							Agregar Proveedor
						</a>
					</div>
				</div>
				<div class="card-body">
					<form method="GET">
						<div class="row">
							<div class="col-lg-3 form-group">
								<label class="small font-weight-bold">Buscar</label>
								<input type="text" class="form-control" name="buscar" value="<?=htmlspecialchars($filtros['buscar'])?>" placeholder="Nombre, NIT, ciudad, contacto...">
							</div>
							<div class="col-lg-2 form-group">
								<label class="small font-weight-bold">Ingreso desde</label>
								<input type="date" class="form-control" name="desde" value="<?=htmlspecialchars($filtros['desde'])?>">
							</div>
							<div class="col-lg-2 form-group">
								<label class="small font-weight-bold">Ingreso hasta</label>
								<input type="date" class="form-control" name="hasta" value="<?=htmlspecialchars($filtros['hasta'])?>">
							</div>
							<div class="col-lg-2 form-group">
								<label class="small font-weight-bold">Evaluación <?=date('Y')?></label>
								<select name="estado" class="form-control">
									<option value="">Todos</option>
									<option value="evaluado" <?=($filtros['estado'] == 'evaluado') ? 'selected' : ''?>>Evaluados</option>
									<option value="pendiente" <?=($filtros['estado'] == 'pendiente') ? 'selected' : ''?>>Pendientes</option>
								</select>
							</div>
							<div class="col-lg-3 form-group d-flex align-items-end">
								<button class="btn btn-hebreo btn-sm mr-2" type="submit">
									<i class="fa fa-search"></i> Filtrar
								</button>
								<a href="<?=BASE_URL?>imprimir/proveedor/exportarProveedores?<?=http_build_query($filtros)?>" target="_blank" class="btn btn-success btn-sm">
									<i class="fas fa-file-excel"></i> Exportar Excel
								</a>
							</div>
						</div>
					</form>
					<div class="row align-items-center mb-3">
						<div class="col-lg-4">
							<div class="card shadow-sm border-0 border-left-primary">
								<div class="card-body d-flex align-items-center">
									<div class="mr-3">
										<i class="fas fa-chart-line fa-2x text-hebreo"></i>
									</div>
									<div>
										<h6 class="font-weight-bold mb-1">Evaluación global de proveedores <?=date('Y')?></h6>
										<h3 class="font-weight-bold text-hebreo mb-0">
											<?=number_format($promedio_evaluados, 2)?> / 5 (<?=number_format($promedio_evaluados * 20, 1)?>%)
										</h3>
										<small class="text-muted">Promedio de <?=count($evaluados_anio)?> evaluaciones</small>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-8 text-right">
							<a href="<?=BASE_URL?>proveedor/proveedoresEvaluados" class="btn btn-success btn-md">
								Proveedores evaluados <?=date('Y')?>
							</a>
						</div>
					</div>
					<div class="table-responsive mt-2">
						<table class="table table-hover table-sm border" width="100%" cellspacing="0">
							<thead>
								<tr class="text-center font-weight-bold">
									<th scope="col">Fecha ingreso</th>
									<th scope="col">Nombre o Razon social</th>
									<th scope="col">Identificacion</th>
									<th scope="col">Telefono</th>
									<th scope="col">Contacto</th>
									<th scope="col">Telefono contacto</th>
									<th scope="col">Detalle producto</th>
									<th scope="col">Evaluación <?=date('Y')?></th>
									<th scope="col">Acciones</th>
								</tr>
							</thead>
							<tbody class="buscar">
								<?php
								foreach ($datos_proveedor as $proveedor) {
									$id_proveedor   = $proveedor['id_proveedor'];
									$nombre         = $proveedor['razon_social'];
									$identificacion = $proveedor['num_identificacion'];
									$telefono       = $proveedor['telefono'];
									$nom_contacto   = $proveedor['contacto'];
									$tel_contacto   = $proveedor['telefono_contacto'];
									$detalle        = $proveedor['detalle_producto'];
									$fecha_ingreso  = $proveedor['fecha_ingreso'];

									$documentos_proveedor = $instancia->validarDocumentosProveedorControl($id_proveedor);
									$evaluacion_proveedor = $instancia->validarEvaluacionProveedorControl($id_proveedor) ?: array();

									$ver_documentos = ($documentos_proveedor['contar'] == 3) ? 'd-none' : '';

									$reevaluacion_proveedor = $instancia->validarReevaluacionProveedorControl($id_proveedor) ?: array();

									// Se puede evaluar cualquier año pendiente del rango (actual -3 a +2), no solo el actual
									$anios_pendientes = $instancia->aniosDisponiblesEvaluacionControl($id_proveedor);
									$ver_evaluacion = (!empty($anios_pendientes) && $documentos_proveedor['contar'] >= 3) ? '' : 'd-none';

									// Como en Royal: se reevalúa si la evaluación del año no llega a "Confiable" (< 4.0)
									// y no hay reevaluación, o la última tampoco llegó
									$ver_reevaluacion = (!empty($evaluacion_proveedor) && $evaluacion_proveedor['total'] < 4.0
										&& (empty($reevaluacion_proveedor) || $reevaluacion_proveedor['total'] < 4.0)) ? '' : 'd-none';

									// Evaluado = tiene evaluación con fecha_evaluacion en el año actual
									if (!empty($evaluacion_proveedor) && !empty($reevaluacion_proveedor)) {
										$estado_evaluacion = '<span class="badge badge-info">Reevaluado - ' . round($reevaluacion_proveedor['total'], 2) . '</span>';
									} elseif (!empty($evaluacion_proveedor)) {
										$estado_evaluacion = '<span class="badge badge-success">Evaluación realizada - ' . round($evaluacion_proveedor['total'], 2) . '</span>';
									} else {
										$estado_evaluacion = '<span class="badge badge-warning">Evaluación pendiente</span>';
									}

									?>
									<tr class="text-center text-uppercase text-dark">
										<td><?=$fecha_ingreso?></td>
										<td>
											<a href="<?=BASE_URL?>proveedor/hojaRegistro?proveedor=<?=base64_encode($id_proveedor)?>"><?=$nombre?></a>
										</td>
										<td><?=$identificacion?></td>
										<td><?=$telefono?></td>
										<td><?=$nom_contacto?></td>
										<td><?=$tel_contacto?></td>
										<td><?=$detalle?></td>
										<td><?=$estado_evaluacion?></td>
										<td>
											<div class="btn-group">
												<a href="<?=BASE_URL?>proveedor/hojaRegistro?proveedor=<?=base64_encode($id_proveedor)?>" class="btn btn-info btn-sm" data-tooltip="tooltip" title="Ver hoja de registro" data-placement="bottom" data-trigger="hover">
													<i class="fa fa-eye"></i>
												</a>
												<a href="<?=BASE_URL?>proveedor/evaluacion?proveedor=<?=base64_encode($id_proveedor)?>" class="btn btn-success btn-sm <?=$ver_evaluacion?>" data-tooltip="tooltip" data-placement="bottom" title="Evaluacion">
													<i class="fas fa-clipboard-list"></i>
												</a>
												<a href="<?=BASE_URL?>proveedor/evaluacion?proveedor=<?=base64_encode($id_proveedor)?>&tipo=reevaluacion" class="btn btn-warning btn-sm <?=$ver_reevaluacion?>" data-tooltip="tooltip" data-placement="bottom" title="Reevaluacion (<?=date('Y')?>)">
													<i class="fas fa-clipboard-check"></i>
												</a>
												<a href="<?=BASE_URL?>proveedor/documentos?proveedor=<?=base64_encode($id_proveedor)?>" class="btn btn-hebreo btn-sm <?=$ver_documentos?>" data-tooltip="tooltip" data-placement="bottom" title="Subir Documentos">
													<i class="fas fa-upload"></i>
												</a>
											</div>
										</td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
include_once VISTA_PATH . 'script_and_final.php';
?>