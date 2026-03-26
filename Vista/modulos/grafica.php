<section class="content">
    <div class="container-fluid">
        <!-- PIE CHART -->
        <div class="row">
            <div class="col-md-6">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Gráfico de Usuarios</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- BAR CHART -->
            <div class="col-md-6">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Gráfico de Reservaciones por dia</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.row -->

        <!-- LINE CHART -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Gráfico de Reservaciones por hora</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header" style="background-color: #808080; color: #000000;">
                                <h3 class="card-title">Reporte de Compras por Rango de Precios</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <canvas id="barChartCompras"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    <!-- Añadir Nueva Gráfica -->
    <section class="content">
        <div class="container-fluid">
            <!-- Fila para los gráficos -->
            <div class="row">
                <!-- Gráfico de Contactos por Tipo -->
                <div class="col-md-6">
                    <div class="card card-secondary">
                        <div class="card-header" style="background-color: #32CD32; color: #000000;">
                            <h3 class="card-title">Gráfico de Contactos por Tipo</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="contactPieChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gráfico de Pagos por Tipo -->
               
            </div>
        </div>
    </section>








    </div>
</section>
</div>